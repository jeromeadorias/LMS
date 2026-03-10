<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\FineController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', fn() => redirect()->route('login'));

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Protected Routes (Authenticated Users)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', fn() => view('dashboard'))->name('dashboard');

    // Book routes - accessible to all authenticated users
    Route::get('/books', [BookController::class, 'index'])->name('books.index');
    Route::get('/books/{book}', [BookController::class, 'show'])->name('books.show');
    Route::get('/books/search', [BookController::class, 'search'])->name('books.search');

    /*
    |--------------------------------------------------------------------------
    | Student Routes
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:student'])->prefix('student')->name('student.')->group(function () {
        Route::get('/borrowings', [BorrowingController::class, 'myBorrowings'])->name('borrowings');
        Route::post('/borrowings', [BorrowingController::class, 'store'])->name('borrowings.store');
        Route::get('/history', [ReportController::class, 'userHistory'])->name('history');
    });

    /*
    |--------------------------------------------------------------------------
    | Librarian Routes
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:librarian'])->prefix('librarian')->name('librarian.')->group(function () {
        // Book management
        Route::get('/books/create', [BookController::class, 'create'])->name('books.create');
        Route::post('/books', [BookController::class, 'store'])->name('books.store');
        Route::get('/books/{book}/edit', [BookController::class, 'edit'])->name('books.edit');
        Route::put('/books/{book}', [BookController::class, 'update'])->name('books.update');
        Route::delete('/books/{book}', [BookController::class, 'destroy'])->name('books.destroy');
        Route::post('/books/{book}/mark-damaged', [BookController::class, 'markDamaged'])->name('books.mark-damaged');

        // Borrowing management
        Route::get('/borrowings', [BorrowingController::class, 'index'])->name('borrowings.index');
        Route::post('/borrowings/{borrowing}/return', [BorrowingController::class, 'returnBook'])->name('borrowings.return');
        Route::post('/borrowings/check-overdue', [BorrowingController::class, 'checkOverdue'])->name('borrowings.check-overdue');

        // Fine management
        Route::put('/fines/{fine}/pay', [FineController::class, 'pay'])->name('fines.pay');

        // Reports
        Route::get('/reports/borrowed', [ReportController::class, 'borrowedBooks'])->name('reports.borrowed');
        Route::get('/reports/overdue', [ReportController::class, 'overdueList'])->name('reports.overdue');
        Route::get('/reports/popular', [ReportController::class, 'popularBooks'])->name('reports.popular');
        Route::post('/reports/send-reminders', [ReportController::class, 'sendReminders'])->name('reports.send-reminders');
    });

    /*
    |--------------------------------------------------------------------------
    | User History Route
    | Accessible by both roles - enforce authorization in the controller
    |--------------------------------------------------------------------------
    */
    Route::get('/reports/user/{user}', [ReportController::class, 'userHistory'])->name('reports.user-history');
});