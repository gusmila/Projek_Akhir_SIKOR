<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\Transaction;
use App\Models\TransactionLog;
use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Throwable;

class TransactionService
{
    /**
     * Mencatat transaksi baru beserta nomor, log transaksi, dan activity log.
     *
     * Semua operasi tulis berada dalam satu DB transaction (docs/PRD.md no.11).
     * Nomor transaksi dibuat di dalam transaction setelah baris harian dikunci
     * agar dua proses bersamaan tidak memperoleh nomor yang sama.
     *
     * @param  array<string, mixed>  $data
     */
    public function create(
        array $data,
        string $type,
        User $user,
        ?UploadedFile $proof = null,
        ?string $ipAddress = null,
    ): Transaction {
        $proofPath = $proof?->store('transactions', 'public');

        try {
            return DB::transaction(function () use ($data, $type, $user, $proofPath, $ipAddress): Transaction {
                $date = Carbon::parse((string) $data['transaction_date']);

                $this->lockDailyNumberSequence($type, $date);

                if ($type === 'expense') {
                    $this->ensureSufficientBalance($data['amount']);
                }

                $transaction = Transaction::query()->create([
                    'transaction_number' => $this->generateUniqueTransactionNumber($type, $date),
                    'type' => $type,
                    'transaction_date' => $date->toDateString(),
                    'amount' => $data['amount'],
                    'description' => $data['description'],
                    'proof_path' => $proofPath,
                    'status' => 'active',
                    'cancelled_at' => null,
                    'category_id' => $data['category_id'],
                    'member_id' => $data['member_id'] ?? null,
                    'activity_id' => $data['activity_id'] ?? null,
                    'user_id' => $user->getKey(),
                ]);

                $transaction->load(['category', 'member', 'activity']);

                TransactionLog::query()->create([
                    'transaction_id' => $transaction->getKey(),
                    'user_id' => $user->getKey(),
                    'action' => 'created',
                    'old_data' => null,
                    'new_data' => $this->snapshot($transaction),
                    'note' => 'Transaksi dicatat.',
                ]);

                $this->recordActivity(
                    $user,
                    'created',
                    'transaction',
                    sprintf(
                        '%s %s sebesar %s dicatat.',
                        $this->typeLabel($type),
                        $transaction->transaction_number,
                        $this->formatAmount($transaction->amount),
                    ),
                    $ipAddress,
                );

                return $transaction;
            });
        } catch (Throwable $exception) {
            if ($proofPath !== null) {
                Storage::disk('public')->delete($proofPath);
            }

            throw $exception;
        }
    }

    /**
     * Memperbarui transaksi aktif dan mencatat perubahan pada transaction_logs.
     *
     * @param  array<string, mixed>  $data
     */
    public function update(
        Transaction $transaction,
        array $data,
        User $user,
        ?UploadedFile $proof = null,
        ?string $ipAddress = null,
    ): Transaction {
        $newProofPath = $proof?->store('transactions', 'public');
        $oldProofPath = null;

        try {
            $updated = DB::transaction(function () use ($transaction, $data, $user, $newProofPath, $ipAddress, &$oldProofPath): Transaction {
                $locked = Transaction::query()
                    ->whereKey($transaction->getKey())
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($locked->status !== 'active') {
                    throw ValidationException::withMessages([
                        'transaction' => 'Transaksi yang sudah dibatalkan tidak dapat diubah.',
                    ]);
                }

                if ($locked->type === 'expense') {
                    $this->ensureSufficientBalance($data['amount'], $locked->getKey());
                }

                $oldData = $this->snapshot($locked);
                $oldProofPath = $locked->proof_path;

                $locked->fill([
                    'transaction_date' => Carbon::parse((string) $data['transaction_date'])->toDateString(),
                    'amount' => $data['amount'],
                    'description' => $data['description'],
                    'category_id' => $data['category_id'],
                    'member_id' => $data['member_id'] ?? null,
                    'activity_id' => $data['activity_id'] ?? null,
                ]);

                if ($newProofPath !== null) {
                    $locked->proof_path = $newProofPath;
                }

                $locked->save();
                $locked->load(['category', 'member', 'activity']);

                TransactionLog::query()->create([
                    'transaction_id' => $locked->getKey(),
                    'user_id' => $user->getKey(),
                    'action' => 'updated',
                    'old_data' => $oldData,
                    'new_data' => $this->snapshot($locked),
                    'note' => 'Transaksi diperbarui.',
                ]);

                $this->recordActivity(
                    $user,
                    'updated',
                    'transaction',
                    sprintf('Transaksi %s diperbarui.', $locked->transaction_number),
                    $ipAddress,
                );

                return $locked;
            });
        } catch (Throwable $exception) {
            if ($newProofPath !== null) {
                Storage::disk('public')->delete($newProofPath);
            }

            throw $exception;
        }

        if ($newProofPath !== null && $oldProofPath !== null && $oldProofPath !== $newProofPath) {
            Storage::disk('public')->delete($oldProofPath);
        }

        return $updated;
    }

    /**
     * Membatalkan transaksi tanpa menghapus data (docs/PRD.md no.4).
     */
    public function cancel(Transaction $transaction, User $user, ?string $ipAddress = null): Transaction
    {
        return DB::transaction(function () use ($transaction, $user, $ipAddress): Transaction {
            $locked = Transaction::query()
                ->whereKey($transaction->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($locked->status === 'cancelled') {
                throw ValidationException::withMessages([
                    'transaction' => 'Transaksi ini sudah dibatalkan.',
                ]);
            }

            $oldData = $this->snapshot($locked);

            $locked->update([
                'status' => 'cancelled',
                'cancelled_at' => now(),
            ]);

            $locked->load(['category', 'member', 'activity']);

            TransactionLog::query()->create([
                'transaction_id' => $locked->getKey(),
                'user_id' => $user->getKey(),
                'action' => 'cancelled',
                'old_data' => $oldData,
                'new_data' => $this->snapshot($locked),
                'note' => 'Transaksi dibatalkan.',
            ]);

            $this->recordActivity(
                $user,
                'cancelled',
                'transaction',
                sprintf('Transaksi %s dibatalkan.', $locked->transaction_number),
                $ipAddress,
            );

            return $locked;
        });
    }

    /**
     * Menghapus transaksi secara permanen. Hanya transaksi yang sudah dibatalkan
     * yang boleh dihapus agar riwayat keuangan tidak hilang tanpa jejak.
     */
    public function delete(Transaction $transaction, User $user, ?string $ipAddress = null): void
    {
        $proofPath = null;
        $transactionNumber = $transaction->transaction_number;

        DB::transaction(function () use ($transaction, $user, $ipAddress, &$proofPath, &$transactionNumber): void {
            $locked = Transaction::query()
                ->whereKey($transaction->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($locked->status !== 'cancelled') {
                throw ValidationException::withMessages([
                    'transaction' => 'Batalkan transaksi terlebih dahulu sebelum menghapus permanen.',
                ]);
            }

            $proofPath = $locked->proof_path;
            $transactionNumber = $locked->transaction_number;

            $locked->delete();

            $this->recordActivity(
                $user,
                'deleted',
                'transaction',
                sprintf('Transaksi %s dihapus permanen.', $transactionNumber),
                $ipAddress,
            );
        });

        if ($proofPath !== null) {
            Storage::disk('public')->delete($proofPath);
        }
    }

    /**
     * Mengunci query hitungan nomor transaksi harian sebelum nomor baru dibuat.
     */
    private function lockDailyNumberSequence(string $type, CarbonInterface $date): void
    {
        Transaction::query()
            ->where('type', $type)
            ->where('transaction_date', $date->format('Y-m-d'))
            ->lockForUpdate()
            ->count();
    }

    /**
     * Menghasilkan nomor unik meskipun ada nomor yang bolong akibat hapus permanen.
     *
     * TransactionNumberService memakai hitungan baris, sehingga menghapus
     * transaksi lama dapat membuat nomor berikutnya bentrok. Nomor tetap dibuat
     * lewat service tersebut, lalu dinaikkan ke urutan tertinggi + 1 bila perlu.
     */
    private function generateUniqueTransactionNumber(string $type, CarbonInterface $date): string
    {
        $generated = TransactionNumberService::generate($type, $date);
        $separatorPosition = strrpos($generated, '-');

        if ($separatorPosition === false) {
            return $generated;
        }

        $prefix = substr($generated, 0, $separatorPosition + 1);
        $generatedSequence = (int) substr($generated, $separatorPosition + 1);

        $highestSequence = Transaction::query()
            ->where('type', $type)
            ->whereDate('transaction_date', $date->format('Y-m-d'))
            ->pluck('transaction_number')
            ->reduce(function (int $highest, string $number): int {
                $position = strrpos($number, '-');

                return $position === false
                    ? $highest
                    : max($highest, (int) substr($number, $position + 1));
            }, 0);

        return $prefix.str_pad((string) max($generatedSequence, $highestSequence + 1), 4, '0', STR_PAD_LEFT);
    }

    /**
     * Memastikan saldo aktif cukup untuk pengeluaran.
     *
     * Saldo dihitung dari query agregat SUM(amount) status active, bukan kolom
     * tersimpan. Baris aktif dikunci (lockForUpdate) dalam DB transaction agar
     * dua pengeluaran bersamaan tidak melampaui saldo.
     */
    private function ensureSufficientBalance(mixed $amount, ?int $excludeTransactionId = null): void
    {
        $totals = Transaction::query()
            ->where('status', 'active')
            ->when(
                $excludeTransactionId !== null,
                fn (Builder $query) => $query->whereKeyNot($excludeTransactionId),
            )
            ->selectRaw("COALESCE(SUM(CASE WHEN type = 'income' THEN amount ELSE 0 END), 0) AS income")
            ->selectRaw("COALESCE(SUM(CASE WHEN type = 'expense' THEN amount ELSE 0 END), 0) AS expense")
            ->lockForUpdate()
            ->first();

        $balanceInCents = $this->toCents($totals?->income) - $this->toCents($totals?->expense);
        $amountInCents = $this->toCents($amount);

        if ($amountInCents > $balanceInCents) {
            throw ValidationException::withMessages([
                'amount' => sprintf(
                    'Saldo tidak cukup untuk pengeluaran ini. Saldo aktif saat ini %s.',
                    $this->formatAmount($balanceInCents / 100),
                ),
            ]);
        }
    }

    /**
     * Snapshot transaksi untuk old_data/new_data pada transaction_logs.
     *
     * @return array<string, mixed>
     */
    private function snapshot(Transaction $transaction): array
    {
        return [
            'transaction_number' => $transaction->transaction_number,
            'type' => $transaction->type,
            'transaction_date' => $transaction->transaction_date?->toDateString(),
            'amount' => (string) $transaction->amount,
            'description' => $transaction->description,
            'proof_path' => $transaction->proof_path,
            'status' => $transaction->status,
            'cancelled_at' => $transaction->cancelled_at?->toDateTimeString(),
            'category_id' => $transaction->category_id,
            'category_name' => $transaction->category?->name,
            'member_id' => $transaction->member_id,
            'member_name' => $transaction->member?->full_name,
            'activity_id' => $transaction->activity_id,
            'activity_name' => $transaction->activity?->name,
            'user_id' => $transaction->user_id,
        ];
    }

    /**
     * Menulis activity log global untuk modul transaksi.
     */
    private function recordActivity(
        User $user,
        string $action,
        string $module,
        string $description,
        ?string $ipAddress,
    ): void {
        ActivityLog::query()->create([
            'user_id' => $user->getKey(),
            'action' => $action,
            'module' => $module,
            'description' => $description,
            'ip_address' => $ipAddress,
        ]);
    }

    private function typeLabel(string $type): string
    {
        return $type === 'income' ? 'Pemasukan' : 'Pengeluaran';
    }

    private function formatAmount(mixed $amount): string
    {
        return 'Rp '.number_format((float) $amount, 2, ',', '.');
    }

    private function toCents(mixed $amount): int
    {
        return (int) round(((float) $amount) * 100);
    }
}
