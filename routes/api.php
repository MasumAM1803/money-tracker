<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryExpenseController;
use App\Http\Controllers\Api\CategoryIncomeController;
use App\Http\Controllers\Api\ExpenseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// ===== EXPENSES
Route::get('/expenses', [ExpenseController::class, 'index'])->name('expenses.index');
Route::get('/expenses/{id}', [ExpenseController::class, 'show'])->name('expenses.show');
Route::post('/expenses', [ExpenseController::class, 'store'])->name('expenses.store');
Route::post('/expenses/{id}', [ExpenseController::class, 'update'])->name('expenses.update');
// ===== INCOMES
Route::get('/incomes', [ExpenseController::class, 'index'])->name('incomes.index');
Route::get('/incomes/{id}', [ExpenseController::class, 'show'])->name('incomes.show');
Route::post('/incomes', [ExpenseController::class, 'store'])->name('incomes.store');
Route::post('/incomes/{id}', [ExpenseController::class, 'update'])->name('incomes.update');
// ===== CATEGORIES of EXPENSES
Route::get('/categories/expenses', [CategoryExpenseController::class, 'index'])->name('categories.expenses.index');
Route::get('/categories/expenses/{id}', [CategoryExpenseController::class, 'show'])->name('categories.expenses.show');
Route::post('/categories/expenses', [CategoryExpenseController::class, 'store'])->name('categories.expenses.store');
Route::post('/categories/expenses/{id}', [CategoryExpenseController::class, 'update'])->name('categories.expenses.update');
// ===== CATEGORIES of INCOMES
Route::get('/categories/incomes', [CategoryIncomeController::class, 'index'])->name('categories.incomes.index');
Route::get('/categories/incomes/{id}', [CategoryIncomeController::class, 'show'])->name('categories.incomes.show');
Route::post('/categories/incomes', [CategoryIncomeController::class, 'store'])->name('categories.incomes.store');
Route::post('/categories/incomes/{id}', [CategoryIncomeController::class, 'update'])->name('categories.incomes.update');