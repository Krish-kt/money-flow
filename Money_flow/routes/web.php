<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\IncomeController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TransactionController;


// Home Page
Route::get('/', function () {
    return view('welcome');
});

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'show'])->name('register.show');
    Route::post('/register', [RegisterController::class, 'register'])->name('register.perform');

    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.perform');
});

// Logout Route
Route::middleware('auth')->post('/logout', [LoginController::class, 'logout'])->name('logout.perform');

// Protected Routes (Requires Authentication)
Route::middleware(['auth'])->group(function () {

    // ✅ Dashboard (Without Controller)
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Income Routes
    Route::get('/income', [IncomeController::class, 'index'])->name('income.index');
    Route::post('/income/store', [IncomeController::class, 'store'])->name('income.store');

    // Expense Routes
    Route::get('/expenses', [ExpenseController::class, 'index'])->name('expenses.index');
    Route::post('/expense/store', [ExpenseController::class, 'store'])->name('expense.store');

    // Transaction Routes
    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');

    // User Profile & Settings
    Route::get('/user', [UserController::class, 'index'])->name('user.index');
    Route::get('/user/change-password', [UserController::class, 'changePassword'])->name('user.changePassword');

    // Expense Report
    Route::get('/expenses/report', [ExpenseController::class, 'report'])->name('expenses.report');



});

