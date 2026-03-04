<?php

use App\Http\Controllers\AIToolController;
use App\Http\Controllers\BillingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GenerateController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TemplateController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::get('/ai-tools', [AIToolController::class, 'index'])->name('ai-tools.index');
    Route::get('/ai-tools/{tool}', [AIToolController::class, 'show'])->name('ai-tools.show')->where('tool', 'blog|instagram|product|email');

    Route::post('/generate', GenerateController::class)->name('generate');

    Route::get('/history', [HistoryController::class, 'index'])->name('history.index');

    Route::get('/billing', BillingController::class)->name('billing.index');

    Route::resource('templates', TemplateController::class)->except(['show']);
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
