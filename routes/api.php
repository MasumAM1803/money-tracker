<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryExpenseController;
use App\Http\Controllers\Api\CategoryIncomeController;
use App\Http\Controllers\Api\ExpenseController;
use App\Http\Controllers\Api\IncomeController;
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
Route::delete('/expenses/{id}', [ExpenseController::class, 'destroy'])->name('expenses.destroy');
// ===== INCOMES
Route::get('/incomes', [IncomeController::class, 'index'])->name('incomes.index');
Route::get('/incomes/{id}', [IncomeController::class, 'show'])->name('incomes.show');
Route::post('/incomes', [IncomeController::class, 'store'])->name('incomes.store');
Route::post('/incomes/{id}', [IncomeController::class, 'update'])->name('incomes.update');
Route::delete('/incomes/{id}', [IncomeController::class, 'destroy'])->name('incomes.destroy');
// ===== CATEGORIES of EXPENSES
Route::get('/categories/expenses', [CategoryExpenseController::class, 'index'])->name('categories.expenses.index');
Route::get('/categories/expenses/{id}', [CategoryExpenseController::class, 'show'])->name('categories.expenses.show');
Route::post('/categories/expenses', [CategoryExpenseController::class, 'store'])->name('categories.expenses.store');
Route::post('/categories/expenses/{id}', [CategoryExpenseController::class, 'update'])->name('categories.expenses.update');
Route::delete('/categories/expenses/{id}', [CategoryExpenseController::class, 'destroy'])->name('categories.expenses.destroy');
// ===== CATEGORIES of INCOMES
Route::get('/categories/incomes', [CategoryIncomeController::class, 'index'])->name('categories.incomes.index');
Route::get('/categories/incomes/{id}', [CategoryIncomeController::class, 'show'])->name('categories.incomes.show');
Route::post('/categories/incomes', [CategoryIncomeController::class, 'store'])->name('categories.incomes.store');
Route::post('/categories/incomes/{id}', [CategoryIncomeController::class, 'update'])->name('categories.incomes.update');
Route::delete('/categories/incomes/{id}', [CategoryIncomeController::class, 'destroy'])->name('categories.incomes.destroy');
