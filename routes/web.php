<?php

use App\Http\Controllers\DownloadController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SummarizeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/dashboard', [HomeController::class, 'dashboard'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::post('/summarize', [SummarizeController::class, '__invoke'])
    ->middleware(['throttle:summarize', 'throttle:summarize.ai'])
    ->name('summarize');

Route::middleware('auth')->group(function () {
    Route::get('/history', [HistoryController::class, 'index'])->name('history.index');
    Route::get('/history/{summary}', [HistoryController::class, 'show'])->name('history.show');
    Route::delete('/history/{summary}', [HistoryController::class, 'destroy'])->name('history.destroy');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/summaries/{summary}/download/{format}', [DownloadController::class, '__invoke'])
    ->middleware('auth')
    ->name('summaries.download');

Route::post('/download', [DownloadController::class, 'guest'])
    ->name('download.guest');

require __DIR__.'/auth.php';
