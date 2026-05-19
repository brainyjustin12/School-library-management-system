<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BorrowerController;
use App\Http\Controllers\BorrowedBookController;
use App\Http\Controllers\ReturnedBookController;
use App\Http\Controllers\ReportController;

Route::get('/', fn() => redirect('/login'));
// Auth
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected
Route::middleware('auth')->group(function () {
    // Insert-only forms (per spec) -- we still show list for usability
    Route::get('/books', [BookController::class, 'index'])->name('books.index');
    Route::post('/books', [BookController::class, 'store'])->name('books.store');

    Route::get('/borrowers', [BorrowerController::class, 'index'])->name('borrowers.index');
    Route::post('/borrowers', [BorrowerController::class, 'store'])->name('borrowers.store');

    Route::get('/borrowed', [BorrowedBookController::class, 'index'])->name('borrowed.index');
    Route::post('/borrowed', [BorrowedBookController::class, 'store'])->name('borrowed.store');

    // Full CRUD on returned_book
    Route::get('/returned', [ReturnedBookController::class, 'index'])->name('returned.index');
    Route::post('/returned', [ReturnedBookController::class, 'store'])->name('returned.store');
    Route::get('/returned/{id}/edit', [ReturnedBookController::class, 'edit'])->name('returned.edit');
    Route::put('/returned/{id}', [ReturnedBookController::class, 'update'])->name('returned.update');
    Route::delete('/returned/{id}', [ReturnedBookController::class, 'destroy'])->name('returned.destroy');

    // Report
    Route::get('/report', [ReportController::class, 'index'])->name('report.index');
});
