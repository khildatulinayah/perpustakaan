<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\FineController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| Redirect ke Login
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| Pustakawan (Admin) - new alias group
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:perpustakawan,pustakawan'])->prefix('pustakawan')->name('pustakawan.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'perpustakawan'])->name('dashboard');

    // Kelola Buku
    Route::resource('books', BookController::class);

    // Kelola Peminjaman (Admin bisa full control)
    Route::get('/borrowings', [BorrowingController::class, 'index'])->name('borrowings.index');
    Route::get('/borrowings/create', [BorrowingController::class, 'create'])->name('borrowings.create');
    Route::post('/borrowings', [BorrowingController::class, 'store'])->name('borrowings.store');
    Route::get('/borrowings/{borrowing}/edit', [BorrowingController::class, 'edit'])->name('borrowings.edit');
    Route::put('/borrowings/{borrowing}', [BorrowingController::class, 'update'])->name('borrowings.update');
    Route::get('/borrowings/{borrowing}', [BorrowingController::class, 'show'])->name('borrowings.show');
    Route::patch('/borrowings/{id}/approve', [BorrowingController::class, 'approve'])->name('borrowings.approve');
    Route::patch('/borrowings/{id}/start', [BorrowingController::class, 'startBorrow'])->name('borrowings.start');
    Route::patch('/borrowings/{id}/reject', [BorrowingController::class, 'reject'])->name('borrowings.reject');
    Route::patch('/borrowings/{id}/return', [BorrowingController::class, 'returnBook'])->name('borrowings.return');
    Route::patch('/borrowings/{id}/pay-fine', [BorrowingController::class, 'payFine'])->name('borrowings.pay-fine');
    Route::patch('/borrowings/{id}/unpay-fine', [BorrowingController::class, 'unpayFine'])->name('borrowings.unpay-fine');
    Route::patch('/borrowings/{id}/recalc-fine', [BorrowingController::class, 'recalcFine'])->name('borrowings.recalc-fine');
    Route::delete('/borrowings/{borrowing}', [BorrowingController::class, 'destroy'])->name('borrowings.destroy');

    // Denda
    Route::get('/fines', [FineController::class, 'index'])->name('fines.index');
    Route::patch('/fines/recalc-all', [FineController::class, 'recalcAll'])->name('fines.recalc-all');
    Route::patch('/fines/{id}/recalc', [FineController::class, 'recalc'])->name('fines.recalc');
    Route::patch('/fines/{id}/pay', [FineController::class, 'pay'])->name('fines.pay');
    Route::patch('/fines/{id}/unpay', [FineController::class, 'unpay'])->name('fines.unpay');
    Route::patch('/fines/{id}/pay-partial', [FineController::class, 'payPartial'])->name('fines.pay-partial');

    // Kelola Users
    Route::resource('users', UserController::class);
});

/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Perpustakawan (Admin) - legacy group
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:perpustakawan,pustakawan'])->prefix('perpustakawan')->name('perpustakawan.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'perpustakawan'])->name('dashboard');

    // Kelola Buku
    Route::resource('books', BookController::class);

    // Kelola Peminjaman (Admin bisa full control)
    Route::get('/borrowings', [BorrowingController::class, 'index'])->name('borrowings.index');
    Route::get('/borrowings/create', [BorrowingController::class, 'create'])->name('borrowings.create');
    Route::post('/borrowings', [BorrowingController::class, 'store'])->name('borrowings.store');
    Route::get('/borrowings/{borrowing}/edit', [BorrowingController::class, 'edit'])->name('borrowings.edit');
    Route::put('/borrowings/{borrowing}', [BorrowingController::class, 'update'])->name('borrowings.update');
    Route::get('/borrowings/{borrowing}', [BorrowingController::class, 'show'])->name('borrowings.show');
    Route::patch('/borrowings/{id}/approve', [BorrowingController::class, 'approve'])->name('borrowings.approve');
    Route::patch('/borrowings/{id}/start', [BorrowingController::class, 'startBorrow'])->name('borrowings.start');
    Route::patch('/borrowings/{id}/reject', [BorrowingController::class, 'reject'])->name('borrowings.reject');
    Route::patch('/borrowings/{id}/return', [BorrowingController::class, 'returnBook'])->name('borrowings.return');
    Route::patch('/borrowings/{id}/pay-fine', [BorrowingController::class, 'payFine'])->name('borrowings.pay-fine');
    Route::delete('/borrowings/{borrowing}', [BorrowingController::class, 'destroy'])->name('borrowings.destroy');

    // Denda
    Route::get('/fines', [FineController::class, 'index'])->name('fines.index');
    Route::patch('/fines/recalc-all', [FineController::class, 'recalcAll'])->name('fines.recalc-all');
    Route::patch('/fines/{id}/recalc', [FineController::class, 'recalc'])->name('fines.recalc');
    Route::patch('/fines/{id}/pay', [FineController::class, 'pay'])->name('fines.pay');
    Route::patch('/fines/{id}/unpay', [FineController::class, 'unpay'])->name('fines.unpay');

    // Kelola Users
    Route::resource('users', UserController::class);
});

/*
|--------------------------------------------------------------------------
| Guru
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:guru'])->prefix('guru')->name('guru.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'guru'])->name('dashboard');

    // Lihat Buku
    Route::get('/books', [BookController::class, 'index'])->name('books.index');
    Route::get('/books/{book}', [BookController::class, 'show'])->name('books.show');

    // Pengajuan Peminjaman
    Route::get('/borrowings', [BorrowingController::class, 'index'])->name('borrowings.index');
    Route::post('/borrowings/request', [BorrowingController::class, 'requestBorrow'])->name('borrowings.request');
    Route::patch('/borrowings/{id}/return', [BorrowingController::class, 'requestReturn'])->name('borrowings.return');
    Route::patch('/borrowings/{id}/pay-fine', [BorrowingController::class, 'payFine'])->name('borrowings.pay-fine');

    // Denda
    Route::get('/fines', [FineController::class, 'index'])->name('fines.index');
    Route::patch('/fines/{id}/pay', [FineController::class, 'pay'])->name('fines.pay');
});

/*
|--------------------------------------------------------------------------
| Siswa
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:siswa'])->prefix('siswa')->name('siswa.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'siswa'])->name('dashboard');

    // Lihat Buku
    Route::get('/books', [BookController::class, 'index'])->name('books.index');
    Route::get('/books/{book}', [BookController::class, 'show'])->name('books.show');

    // Pengajuan Peminjaman
    Route::get('/borrowings', [BorrowingController::class, 'index'])->name('borrowings.index');
    Route::post('/borrowings/request', [BorrowingController::class, 'requestBorrow'])->name('borrowings.request');
    Route::patch('/borrowings/{id}/return', [BorrowingController::class, 'requestReturn'])->name('borrowings.requestReturn');

    // Denda
    Route::get('/fines', [BorrowingController::class, 'fines'])->name('fines.index');
});
