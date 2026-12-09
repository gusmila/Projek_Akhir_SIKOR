<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTransactionRequest;
use App\Http\Requests\UpdateTransactionRequest;
use App\Models\Activity;
use App\Models\Category;
use App\Models\Member;
use App\Models\Transaction;
use App\Services\BalanceService;
use App\Services\TransactionService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

abstract class TransactionController extends Controller
{
    public function __construct(protected readonly TransactionService $transactionService) {}

    /**
     * Jenis transaksi yang dikelola controller turunan: income atau expense.
     */
    abstract protected function transactionType(): string;

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $categoryId = max(0, $request->integer('category_id'));
        $dateFrom = $this->filterDate($request->query('date_from'));
        $dateTo = $this->filterDate($request->query('date_to'));
        $status = $request->query('status');

        if (! in_array($status, ['active', 'cancelled'], true)) {
            $status = null;
        }

        $transactions = Transaction::query()
            ->where('type', $this->transactionType())
            ->with(['category', 'member', 'user'])
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('transaction_number', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhereHas('category', fn (Builder $query) => $query->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('member', fn (Builder $query) => $query->where('full_name', 'like', "%{$search}%"));
                });
            })
            ->when($categoryId > 0, fn (Builder $query) => $query->where('category_id', $categoryId))
            ->when($dateFrom !== null, fn (Builder $query) => $query->whereDate('transaction_date', '>=', $dateFrom))
            ->when($dateTo !== null, fn (Builder $query) => $query->whereDate('transaction_date', '<=', $dateTo))
            ->when($status !== null, fn (Builder $query) => $query->where('status', $status))
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('transactions.index', [
            'transactions' => $transactions,
            'categories' => $this->categories(),
            'type' => $this->transactionType(),
            'typeLabel' => $this->typeLabel(),
            'routePrefix' => $this->transactionType(),
            'search' => $search,
            'categoryId' => $categoryId,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
            'status' => $status,
            'totals' => BalanceService::totals(),
        ]);
    }

    public function create(): View
    {
        return view('transactions.form', $this->formData(
            new Transaction(['type' => $this->transactionType()]),
        ));
    }

    public function store(StoreTransactionRequest $request): RedirectResponse
    {
        $data = $request->validated();
        unset($data['proof']);

        $transaction = $this->transactionService->create(
            $data,
            $this->transactionType(),
            $request->user(),
            $request->file('proof'),
            $request->ip(),
        );

        return redirect()
            ->route($this->transactionType().'.show', $transaction)
            ->with('success', $this->typeLabel().' berhasil dicatat.');
    }

    public function show(Transaction $transaction): View
    {
        $this->ensureCorrectType($transaction);

        $transaction->load([
            'category',
            'member',
            'activity',
            'user',
            'logs' => function (HasMany $query): void {
                $query->with('user')->latest('created_at')->latest('id');
            },
        ]);

        return view('transactions.show', [
            'transaction' => $transaction,
            'type' => $this->transactionType(),
            'typeLabel' => $this->typeLabel(),
            'routePrefix' => $this->transactionType(),
        ]);
    }

    public function edit(Transaction $transaction): View|RedirectResponse
    {
        $this->ensureCorrectType($transaction);

        if ($transaction->status !== 'active') {
            return redirect()
                ->route($this->transactionType().'.show', $transaction)
                ->withErrors(['transaction' => 'Transaksi yang sudah dibatalkan tidak dapat diubah.']);
        }

        return view('transactions.form', $this->formData($transaction));
    }

    public function update(UpdateTransactionRequest $request, Transaction $transaction): RedirectResponse
    {
        $this->ensureCorrectType($transaction);

        $data = $request->validated();
        unset($data['proof']);

        $transaction = $this->transactionService->update(
            $transaction,
            $data,
            $request->user(),
            $request->file('proof'),
            $request->ip(),
        );

        return redirect()
            ->route($this->transactionType().'.show', $transaction)
            ->with('success', $this->typeLabel().' berhasil diperbarui.');
    }

    public function destroy(Request $request, Transaction $transaction): RedirectResponse
    {
        $this->ensureCorrectType($transaction);

        $this->transactionService->delete($transaction, $request->user(), $request->ip());

        return redirect()
            ->route($this->transactionType().'.index')
            ->with('success', 'Transaksi berhasil dihapus permanen.');
    }

    public function cancel(Request $request, Transaction $transaction): RedirectResponse
    {
        $this->ensureCorrectType($transaction);

        $transaction = $this->transactionService->cancel($transaction, $request->user(), $request->ip());

        return redirect()
            ->route($this->transactionType().'.show', $transaction)
            ->with('success', 'Transaksi berhasil dibatalkan. Saldo telah diperbarui.');
    }

    /**
     * @return array<string, mixed>
     */
    private function formData(Transaction $transaction): array
    {
        return [
            'transaction' => $transaction,
            'categories' => $this->categories(),
            'members' => $this->members($transaction),
            'activities' => $this->activities(),
            'type' => $this->transactionType(),
            'typeLabel' => $this->typeLabel(),
            'routePrefix' => $this->transactionType(),
        ];
    }

    /**
     * @return Collection<int, Category>
     */
    private function categories(): Collection
    {
        return Category::query()
            ->where('type', $this->transactionType())
            ->orderBy('name')
            ->get();
    }

    /**
     * Daftar anggota aktif; anggota yang sudah nonaktif tetap ditampilkan jika
     * sedang terhubung ke transaksi yang diedit agar tautannya tidak hilang.
     *
     * @return Collection<int, Member>
     */
    private function members(Transaction $transaction): Collection
    {
        return Member::query()
            ->where(function (Builder $query) use ($transaction): void {
                $query->where('status', 'active');

                if ($transaction->member_id !== null) {
                    $query->orWhereKey($transaction->member_id);
                }
            })
            ->orderBy('full_name')
            ->get();
    }

    /**
     * @return Collection<int, Activity>
     */
    private function activities(): Collection
    {
        return Activity::query()
            ->orderByDesc('start_date')
            ->orderBy('name')
            ->get();
    }

    private function typeLabel(): string
    {
        return $this->transactionType() === 'income' ? 'Pemasukan' : 'Pengeluaran';
    }

    private function filterDate(mixed $value): ?string
    {
        if (! is_string($value) || preg_match('/^\d{4}-\d{2}-\d{2}$/', $value) !== 1) {
            return null;
        }

        return $value;
    }

    private function ensureCorrectType(Transaction $transaction): void
    {
        abort_unless($transaction->type === $this->transactionType(), 404);
    }
}
