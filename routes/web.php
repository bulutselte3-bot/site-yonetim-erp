<?php

use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/admin');
});

Route::middleware(['web', 'auth'])->prefix('admin/reports')->name('reports.')->group(function () {
    Route::get('/statement', [ReportController::class, 'statement'])->name('statement');
    Route::get('/receipt/{payment}', [ReportController::class, 'receipt'])->name('receipt');
    Route::get('/income-expense', [ReportController::class, 'incomeExpense'])->name('income-expense');
    Route::get('/collections', [ReportController::class, 'collections'])->name('collections');
    Route::get('/dues-debt', [ReportController::class, 'duesDebt'])->name('dues-debt');
});
