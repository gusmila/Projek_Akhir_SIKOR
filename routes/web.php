<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\IncomeController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
});

Route::middleware(['auth', 'role:admin,user'])->group(function () {
    Route::get('/dashboard', function () {
        return auth()->user()->isAdmin()
            ? redirect()->route('admin.index')
            : redirect()->route('members.index');
    })->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::resource('members', MemberController::class);
    Route::resource('categories', CategoryController::class)->except(['show']);

    Route::get('/transactions/income', [IncomeController::class, 'index'])
        ->name('income.index')
        ->defaults('transaction_type', 'income');
    Route::get('/transactions/income/create', [IncomeController::class, 'create'])
        ->name('income.create')
        ->defaults('transaction_type', 'income');
    Route::post('/transactions/income', [IncomeController::class, 'store'])
        ->name('income.store')
        ->defaults('transaction_type', 'income');
    Route::get('/transactions/income/{transaction}', [IncomeController::class, 'show'])
        ->name('income.show')
        ->defaults('transaction_type', 'income');
    Route::get('/transactions/income/{transaction}/edit', [IncomeController::class, 'edit'])
        ->name('income.edit')
        ->defaults('transaction_type', 'income');
    Route::put('/transactions/income/{transaction}', [IncomeController::class, 'update'])
        ->name('income.update')
        ->defaults('transaction_type', 'income');
    Route::delete('/transactions/income/{transaction}', [IncomeController::class, 'destroy'])
        ->name('income.destroy')
        ->defaults('transaction_type', 'income');
    Route::post('/transactions/income/{transaction}/cancel', [IncomeController::class, 'cancel'])
        ->name('income.cancel')
        ->defaults('transaction_type', 'income');

    Route::get('/transactions/expense', [ExpenseController::class, 'index'])
        ->name('expense.index')
        ->defaults('transaction_type', 'expense');
    Route::get('/transactions/expense/create', [ExpenseController::class, 'create'])
        ->name('expense.create')
        ->defaults('transaction_type', 'expense');
    Route::post('/transactions/expense', [ExpenseController::class, 'store'])
        ->name('expense.store')
        ->defaults('transaction_type', 'expense');
    Route::get('/transactions/expense/{transaction}', [ExpenseController::class, 'show'])
        ->name('expense.show')
        ->defaults('transaction_type', 'expense');
    Route::get('/transactions/expense/{transaction}/edit', [ExpenseController::class, 'edit'])
        ->name('expense.edit')
        ->defaults('transaction_type', 'expense');
    Route::put('/transactions/expense/{transaction}', [ExpenseController::class, 'update'])
        ->name('expense.update')
        ->defaults('transaction_type', 'expense');
    Route::delete('/transactions/expense/{transaction}', [ExpenseController::class, 'destroy'])
        ->name('expense.destroy')
        ->defaults('transaction_type', 'expense');
    Route::post('/transactions/expense/{transaction}/cancel', [ExpenseController::class, 'cancel'])
        ->name('expense.cancel')
        ->defaults('transaction_type', 'expense');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin', [AdminDashboardController::class, 'index'])->name('admin.index');
    Route::patch('/users/{user}/reactivate', [UserController::class, 'reactivate'])->name('users.reactivate');
    Route::resource('users', UserController::class)->except(['show']);
    Route::get('/activity-logs/export', [ActivityLogController::class, 'export'])->name('activity-logs.export');
    Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');
});
