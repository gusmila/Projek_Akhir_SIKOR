<?php

namespace App\Http\Controllers;

/**
 * Menangani pemasukan. Seluruh aksi CRUD, pembatalan, dan validasi tipe
 * disediakan oleh TransactionController agar tidak duplikat dengan pengeluaran.
 */
class IncomeController extends TransactionController
{
    protected function transactionType(): string
    {
        return 'income';
    }
}
