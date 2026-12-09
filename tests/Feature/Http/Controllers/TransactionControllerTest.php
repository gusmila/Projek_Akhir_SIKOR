<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\Category;
use App\Models\Transaction;
use App\Models\TransactionLog;
use App\Models\User;
use App\Services\BalanceService;
use App\Services\TransactionNumberService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TransactionControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_income_is_created_with_generated_number_and_audit_logs(): void
    {
        $user = User::factory()->bendahara()->create();
        $category = Category::factory()->income()->create();
        $date = now()->toDateString();

        $response = $this->actingAs($user)->post(route('income.store'), $this->validData($category));

        $transaction = Transaction::query()->firstOrFail();

        $response->assertRedirect(route('income.show', $transaction));
        $this->assertSame('income', $transaction->type);
        $this->assertSame('TRX-IN-'.str_replace('-', '', $date).'-0001', $transaction->transaction_number);
        $this->assertSame('active', $transaction->status);
        $this->assertDatabaseHas('transaction_logs', [
            'transaction_id' => $transaction->id,
            'user_id' => $user->id,
            'action' => 'created',
        ]);
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $user->id,
            'module' => 'transaction',
            'action' => 'created',
        ]);

        $log = TransactionLog::query()->firstOrFail();
        $this->assertNull($log->old_data);
        $this->assertSame($transaction->transaction_number, $log->new_data['transaction_number']);
        $this->assertSame('100000.00', $log->new_data['amount']);
    }

    public function test_daily_transaction_numbers_increase_for_the_same_type_and_date(): void
    {
        $user = User::factory()->bendahara()->create();
        $category = Category::factory()->income()->create();
        $date = now()->toDateString();

        $this->actingAs($user)->post(route('income.store'), $this->validData($category))->assertRedirect();
        $this->actingAs($user)->post(route('income.store'), $this->validData($category))->assertRedirect();

        $numbers = Transaction::query()->orderBy('id')->pluck('transaction_number')->all();

        $this->assertSame([
            'TRX-IN-'.str_replace('-', '', $date).'-0001',
            'TRX-IN-'.str_replace('-', '', $date).'-0002',
        ], $numbers);
    }

    public function test_numbering_continues_after_a_cancelled_transaction_is_permanently_deleted(): void
    {
        $user = User::factory()->bendahara()->create();
        $category = Category::factory()->income()->create();
        $date = now()->toDateString();
        $prefix = 'TRX-IN-'.str_replace('-', '', $date).'-';

        foreach (['100000', '200000', '300000'] as $amount) {
            $this->actingAs($user)
                ->post(route('income.store'), $this->validData($category, ['amount' => $amount]))
                ->assertRedirect();
        }

        $first = Transaction::query()->where('transaction_number', $prefix.'0001')->firstOrFail();

        $this->actingAs($user)->post(route('income.cancel', $first))->assertRedirect();
        $this->actingAs($user)->delete(route('income.destroy', $first))->assertRedirect(route('income.index'));

        $response = $this->actingAs($user)->post(
            route('income.store'),
            $this->validData($category, ['amount' => '400000']),
        );

        $newest = Transaction::query()->orderByDesc('id')->firstOrFail();

        $response->assertRedirect(route('income.show', $newest));
        $this->assertSame($prefix.'0004', $newest->transaction_number);
        $this->assertSame(3, Transaction::query()->count());
    }

    public function test_expense_is_created_when_balance_is_sufficient(): void
    {
        $user = User::factory()->bendahara()->create();
        $incomeCategory = Category::factory()->income()->create();
        $expenseCategory = Category::factory()->expense()->create();

        $this->makeTransaction($user, $incomeCategory, 'income', '1000000');

        $response = $this->actingAs($user)->post(
            route('expense.store'),
            $this->validData($expenseCategory, ['amount' => '250000']),
        );

        $expense = Transaction::query()->where('type', 'expense')->firstOrFail();

        $response->assertRedirect(route('expense.show', $expense));
        $this->assertStringStartsWith('TRX-EX-', $expense->transaction_number);
        $this->assertSame('250000.00', $expense->amount);
        $this->assertEquals(750000.0, BalanceService::totals()['saldo']);
    }

    public function test_amount_must_be_greater_than_zero(): void
    {
        $user = User::factory()->bendahara()->create();
        $category = Category::factory()->income()->create();

        foreach (['0', '-50000'] as $amount) {
            $response = $this->actingAs($user)->post(
                route('income.store'),
                $this->validData($category, ['amount' => $amount]),
            );

            $response->assertSessionHasErrors(['amount' => 'Nominal harus lebih besar dari 0.']);
        }

        $this->assertDatabaseCount('transactions', 0);
    }

    public function test_category_type_must_match_the_transaction_type(): void
    {
        $user = User::factory()->bendahara()->create();
        $expenseCategory = Category::factory()->expense()->create();

        $response = $this->actingAs($user)->post(
            route('income.store'),
            $this->validData($expenseCategory),
        );

        $response->assertSessionHasErrors([
            'category_id' => 'Kategori yang dipilih tidak sesuai dengan jenis transaksi.',
        ]);
        $this->assertDatabaseCount('transactions', 0);
    }

    public function test_future_transaction_date_is_rejected(): void
    {
        $user = User::factory()->bendahara()->create();
        $category = Category::factory()->income()->create();

        $response = $this->actingAs($user)->post(
            route('income.store'),
            $this->validData($category, ['transaction_date' => now()->addDay()->toDateString()]),
        );

        $response->assertSessionHasErrors([
            'transaction_date' => 'Tanggal transaksi tidak boleh melebihi hari ini.',
        ]);
        $this->assertDatabaseCount('transactions', 0);
    }

    public function test_expense_cannot_exceed_the_active_balance(): void
    {
        $user = User::factory()->bendahara()->create();
        $incomeCategory = Category::factory()->income()->create();
        $expenseCategory = Category::factory()->expense()->create();

        $this->makeTransaction($user, $incomeCategory, 'income', '100000');

        $response = $this->actingAs($user)->post(
            route('expense.store'),
            $this->validData($expenseCategory, ['amount' => '150000']),
        );

        $response->assertSessionHasErrors('amount');
        $this->assertStringContainsString('Saldo tidak cukup', (string) session('errors')->first('amount'));
        $this->assertDatabaseCount('transactions', 1);
    }

    public function test_transaction_can_be_updated_and_the_change_is_logged(): void
    {
        $user = User::factory()->bendahara()->create();
        $category = Category::factory()->income()->create();
        $transaction = $this->makeTransaction($user, $category, 'income', '100000', [
            'description' => 'Deskripsi lama',
        ]);

        $response = $this->actingAs($user)->put(
            route('income.update', $transaction),
            $this->validData($category, [
                'amount' => '200000',
                'description' => 'Deskripsi baru',
            ]),
        );

        $response->assertRedirect(route('income.show', $transaction));

        $transaction->refresh();
        $this->assertSame('200000.00', $transaction->amount);
        $this->assertSame('Deskripsi baru', $transaction->description);

        $log = TransactionLog::query()->where('action', 'updated')->firstOrFail();
        $this->assertSame('100000.00', $log->old_data['amount']);
        $this->assertSame('200000.00', $log->new_data['amount']);
        $this->assertSame('Deskripsi lama', $log->old_data['description']);
        $this->assertSame('Deskripsi baru', $log->new_data['description']);
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $user->id,
            'module' => 'transaction',
            'action' => 'updated',
        ]);
    }

    public function test_updating_an_expense_rechecks_the_balance_without_counting_itself(): void
    {
        $user = User::factory()->bendahara()->create();
        $incomeCategory = Category::factory()->income()->create();
        $expenseCategory = Category::factory()->expense()->create();

        $this->makeTransaction($user, $incomeCategory, 'income', '100000');
        $expense = $this->makeTransaction($user, $expenseCategory, 'expense', '80000');

        $this->actingAs($user)->put(
            route('expense.update', $expense),
            $this->validData($expenseCategory, ['amount' => '100000']),
        )->assertRedirect(route('expense.show', $expense));

        $response = $this->actingAs($user)->put(
            route('expense.update', $expense),
            $this->validData($expenseCategory, ['amount' => '110000']),
        );

        $response->assertSessionHasErrors('amount');
        $this->assertStringContainsString('Saldo tidak cukup', (string) session('errors')->first('amount'));
        $this->assertSame('100000.00', $expense->refresh()->amount);
    }

    public function test_cancelling_an_expense_restores_the_balance_and_writes_logs(): void
    {
        $user = User::factory()->bendahara()->create();
        $incomeCategory = Category::factory()->income()->create();
        $expenseCategory = Category::factory()->expense()->create();

        $this->makeTransaction($user, $incomeCategory, 'income', '1000000');
        $expense = $this->makeTransaction($user, $expenseCategory, 'expense', '400000');

        $this->assertEquals(600000.0, BalanceService::totals()['saldo']);

        $response = $this->actingAs($user)->post(route('expense.cancel', $expense));

        $response->assertRedirect(route('expense.show', $expense));

        $expense->refresh();
        $this->assertSame('cancelled', $expense->status);
        $this->assertNotNull($expense->cancelled_at);
        $this->assertEquals(1000000.0, BalanceService::totals()['saldo']);

        $log = TransactionLog::query()->where('action', 'cancelled')->firstOrFail();
        $this->assertSame('active', $log->old_data['status']);
        $this->assertSame('cancelled', $log->new_data['status']);
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $user->id,
            'module' => 'transaction',
            'action' => 'cancelled',
        ]);
    }

    public function test_index_shows_balance_from_active_transactions_only(): void
    {
        $user = User::factory()->bendahara()->create();
        $incomeCategory = Category::factory()->income()->create();
        $expenseCategory = Category::factory()->expense()->create();

        $this->makeTransaction($user, $incomeCategory, 'income', '1000000');
        $this->makeTransaction($user, $expenseCategory, 'expense', '300000');
        $this->makeTransaction($user, $incomeCategory, 'income', '500000', ['status' => 'cancelled']);

        $response = $this->actingAs($user)->get(route('income.index'));

        $response->assertOk()
            ->assertSee('Rp 700.000,00')
            ->assertViewHas('totals', function (array $totals): bool {
                return abs($totals['income'] - 1000000.0) < 0.001
                    && abs($totals['expense'] - 300000.0) < 0.001
                    && abs($totals['saldo'] - 700000.0) < 0.001;
            });
    }

    public function test_index_can_be_filtered_by_search_category_date_and_status(): void
    {
        $user = User::factory()->bendahara()->create();
        $categoryA = Category::factory()->income()->create(['name' => 'Iuran Anggota']);
        $categoryB = Category::factory()->income()->create(['name' => 'Sumbangan']);
        $matchingDate = now()->subDays(2)->toDateString();

        $matching = $this->makeTransaction($user, $categoryA, 'income', '100000', [
            'transaction_date' => $matchingDate,
            'description' => 'Iuran Desember',
        ]);
        $otherDate = $this->makeTransaction($user, $categoryA, 'income', '200000', [
            'transaction_date' => now()->subDays(10)->toDateString(),
            'description' => 'Iuran November',
        ]);
        $otherCategory = $this->makeTransaction($user, $categoryB, 'income', '300000', [
            'transaction_date' => now()->subDay()->toDateString(),
            'description' => 'Iuran Desember dari donatur',
        ]);
        $cancelled = $this->makeTransaction($user, $categoryA, 'income', '400000', [
            'transaction_date' => $matchingDate,
            'description' => 'Iuran Desember batal',
            'status' => 'cancelled',
        ]);

        $response = $this->actingAs($user)->get(route('income.index', [
            'search' => 'Iuran Desember',
            'category_id' => $categoryA->id,
            'date_from' => $matchingDate,
            'date_to' => $matchingDate,
            'status' => 'active',
        ]));

        $response->assertOk()
            ->assertSee($matching->transaction_number)
            ->assertDontSee($otherDate->transaction_number)
            ->assertDontSee($otherCategory->transaction_number)
            ->assertDontSee($cancelled->transaction_number)
            ->assertViewHas('transactions', function ($transactions) use ($matching): bool {
                return $transactions->total() === 1 && $transactions->first()->is($matching);
            });
    }

    public function test_proof_over_two_megabytes_is_rejected(): void
    {
        Storage::fake('public');

        $user = User::factory()->bendahara()->create();
        $category = Category::factory()->income()->create();
        $file = UploadedFile::fake()->create('bukti.pdf', 3000, 'application/pdf');

        $response = $this->actingAs($user)->post(
            route('income.store'),
            $this->validData($category, ['proof' => $file]),
        );

        $response->assertSessionHasErrors([
            'proof' => 'Ukuran bukti transaksi maksimal 2 MB.',
        ]);
        $this->assertDatabaseCount('transactions', 0);
        $this->assertCount(0, Storage::disk('public')->files('transactions'));
    }

    public function test_proof_with_invalid_format_is_rejected(): void
    {
        Storage::fake('public');

        $user = User::factory()->bendahara()->create();
        $category = Category::factory()->income()->create();
        $file = UploadedFile::fake()->create('bukti.exe', 100, 'application/x-msdownload');

        $response = $this->actingAs($user)->post(
            route('income.store'),
            $this->validData($category, ['proof' => $file]),
        );

        $response->assertSessionHasErrors(['proof' => 'Format bukti harus jpg, jpeg, png, webp, atau pdf.']);
        $this->assertDatabaseCount('transactions', 0);
    }

    public function test_proof_is_stored_and_physical_file_is_removed_on_permanent_delete(): void
    {
        Storage::fake('public');

        $user = User::factory()->bendahara()->create();
        $category = Category::factory()->income()->create();
        $file = UploadedFile::fake()->create('bukti.pdf', 100, 'application/pdf');

        $this->actingAs($user)->post(
            route('income.store'),
            $this->validData($category, ['proof' => $file]),
        )->assertRedirect();

        $transaction = Transaction::query()->firstOrFail();
        $this->assertNotNull($transaction->proof_path);
        Storage::disk('public')->assertExists($transaction->proof_path);

        $this->actingAs($user)
            ->delete(route('income.destroy', $transaction))
            ->assertSessionHasErrors('transaction');
        $this->assertDatabaseHas('transactions', ['id' => $transaction->id]);

        $this->actingAs($user)->post(route('income.cancel', $transaction))->assertRedirect();
        $this->actingAs($user)
            ->delete(route('income.destroy', $transaction))
            ->assertRedirect(route('income.index'));

        $this->assertDatabaseMissing('transactions', ['id' => $transaction->id]);
        Storage::disk('public')->assertMissing($transaction->proof_path);
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $user->id,
            'module' => 'transaction',
            'action' => 'deleted',
        ]);
    }

    public function test_transaction_pages_render_for_the_owner_type(): void
    {
        $user = User::factory()->bendahara()->create();
        $category = Category::factory()->income()->create();
        $transaction = $this->makeTransaction($user, $category, 'income', '100000', [
            'description' => 'Iuran bulan Desember.',
        ]);

        TransactionLog::query()->create([
            'transaction_id' => $transaction->id,
            'user_id' => $user->id,
            'action' => 'created',
            'old_data' => null,
            'new_data' => [
                'transaction_number' => $transaction->transaction_number,
                'amount' => '100000.00',
            ],
            'note' => 'Transaksi dicatat.',
        ]);

        $this->actingAs($user)
            ->get(route('income.create'))
            ->assertOk()
            ->assertSee('Tambah pemasukan');

        $this->actingAs($user)
            ->get(route('income.edit', $transaction))
            ->assertOk()
            ->assertSee('Ubah pemasukan')
            ->assertSee('Iuran bulan Desember.');

        $this->actingAs($user)
            ->get(route('income.show', $transaction))
            ->assertOk()
            ->assertSee($transaction->transaction_number)
            ->assertSee('Riwayat perubahan')
            ->assertSee('Transaksi dicatat.');

        $this->actingAs($user)
            ->get(route('expense.create'))
            ->assertOk()
            ->assertSee('Tambah pengeluaran');
    }

    public function test_cancelled_transaction_cannot_be_edited_or_cancelled_again(): void
    {
        $user = User::factory()->bendahara()->create();
        $category = Category::factory()->income()->create();
        $transaction = $this->makeTransaction($user, $category, 'income', '100000', ['status' => 'cancelled']);

        $this->actingAs($user)
            ->get(route('income.edit', $transaction))
            ->assertRedirect(route('income.show', $transaction))
            ->assertSessionHasErrors('transaction');

        $this->actingAs($user)
            ->put(route('income.update', $transaction), $this->validData($category))
            ->assertSessionHasErrors('transaction');

        $this->actingAs($user)
            ->post(route('income.cancel', $transaction))
            ->assertSessionHasErrors('transaction');

        $this->assertSame('cancelled', $transaction->refresh()->status);
    }

    public function test_transaction_type_cannot_be_accessed_through_the_other_route(): void
    {
        $user = User::factory()->bendahara()->create();
        $expenseCategory = Category::factory()->expense()->create();
        $expense = $this->makeTransaction($user, $expenseCategory, 'expense', '50000');

        $this->actingAs($user)->get(route('income.show', $expense))->assertNotFound();
        $this->actingAs($user)->get(route('income.edit', $expense))->assertNotFound();
    }

    public function test_guest_cannot_access_transaction_pages(): void
    {
        $this->get(route('income.index'))->assertRedirect(route('login'));
        $this->get(route('expense.index'))->assertRedirect(route('login'));
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function validData(Category $category, array $overrides = []): array
    {
        return array_merge([
            'transaction_date' => now()->toDateString(),
            'category_id' => $category->id,
            'amount' => '100000',
            'description' => 'Iuran anggota bulan Desember.',
        ], $overrides);
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function makeTransaction(
        User $user,
        Category $category,
        string $type,
        string $amount,
        array $overrides = [],
    ): Transaction {
        $date = (string) ($overrides['transaction_date'] ?? now()->toDateString());

        $attributes = array_merge([
            'transaction_number' => TransactionNumberService::generate($type, Carbon::parse($date)),
            'type' => $type,
            'transaction_date' => $date,
            'amount' => $amount,
            'description' => 'Transaksi uji',
            'status' => 'active',
            'cancelled_at' => null,
            'category_id' => $category->id,
            'user_id' => $user->id,
        ], $overrides);

        if ($attributes['status'] === 'cancelled' && $attributes['cancelled_at'] === null) {
            $attributes['cancelled_at'] = now();
        }

        return Transaction::factory()->create($attributes);
    }
}
