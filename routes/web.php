<?php

use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/feedback', [FeedbackController::class, 'create'])->name('feedback.create');
Route::post('/feedback', [FeedbackController::class, 'store'])->name('feedback.store');

Route::get('/submissions', [FeedbackController::class, 'index'])->name('submissions.index');
Route::get('/submissions/{submission}', [FeedbackController::class, 'show'])->name('submissions.show');
Route::get('/submissions/{submission}/edit', [FeedbackController::class, 'edit'])->name('submissions.edit');
Route::put('/submissions/{submission}', [FeedbackController::class, 'update'])->name('submissions.update');
Route::delete('/submissions/{submission}', [FeedbackController::class, 'destroy'])->name('submissions.destroy');
Route::post('/submissions/{submission}/notes', [FeedbackController::class, 'addNote'])->name('submissions.notes.store');
