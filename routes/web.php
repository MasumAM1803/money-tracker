<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TrackerController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return Inertia::render('Home', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
})->name('home');

Route::get('/future-feature', function () {
    return Inertia::render('FutureFeature');
})->name('future-feature');


Route::middleware('auth', 'user-access:admin')->group(function () {
    Route::get('/dashboard', [TrackerController::class, 'index'])->name('dashboard');

    // Route::get('/tracker', [TrackerController::class, 'index'])->name('tracker.index');
    Route::get('/expenses/create', [TrackerController::class, 'createExpense'])->name('expenses.create');
    Route::get('/expenses/edit/{id}', [TrackerController::class, 'editExpense'])->name('expenses.edit');
    Route::get('/expenses/detail/{id}', [TrackerController::class, 'showExpense'])->name('expenses.show');

    Route::get('/incomes/create', [TrackerController::class, 'createIncome'])->name('incomes.create');
    Route::get('/incomes/edit/{id}', [TrackerController::class, 'editIncome'])->name('incomes.edit');
    Route::get('/incomes/detail/{id}', [TrackerController::class, 'showIncome'])->name('incomes.show');
});

Route::middleware('auth', 'user-access:admin')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
