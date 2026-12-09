<?php

namespace App\Http\Controllers;

/**
 * Menangani pengeluaran. Seluruh aksi CRUD, pembatalan, cek saldo, dan
 * validasi tipe disediakan oleh TransactionController.
 */
class ExpenseController extends TransactionController
{
    protected function transactionType(): string
    {
        return 'expense';
    }
}
