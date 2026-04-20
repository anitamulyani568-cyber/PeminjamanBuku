<?php

use App\Http\Controllers\Admin\BookController as AdminBookController;
use App\Http\Controllers\Admin\BorrowingController as AdminBorrowingController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\UploadTestController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\User\BookController as UserBookController;
use App\Http\Controllers\User\BorrowingController as UserBorrowingController;
use App\Http\Controllers\User\DashboardController as UserDashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::get('/dashboard', function () {
    return redirect()->route(auth()->user()->isAdmin() ? 'admin.dashboard' : 'user.dashboard');
})->middleware('auth')->name('dashboard');

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::resource('/books', AdminBookController::class);
        Route::resource('/borrowings', AdminBorrowingController::class)->only(['index', 'show', 'destroy']);
        Route::patch('/borrowings/{borrowing}/status', [AdminBorrowingController::class, 'updateStatus'])->name('borrowings.update-status');
        Route::resource('/users', AdminUserController::class);

        // Test upload routes (REMOVE AFTER TESTING)
        Route::get('/test-upload', [UploadTestController::class, 'show'])->name('test-upload.show');
        Route::post('/test-upload', [UploadTestController::class, 'test'])->name('test-upload.upload');
        Route::get('/test-upload-logs', [UploadTestController::class, 'logs'])->name('test-upload.logs');

    });

Route::prefix('user')
    ->name('user.')
    ->middleware(['auth', 'role:user'])
    ->group(function () {
        Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');
        Route::get('/books', [UserBookController::class, 'index'])->name('books.index');
        Route::get('/books/{book}', [UserBookController::class, 'show'])->name('books.show');
        Route::post('/books/{book}/borrow', [UserBorrowingController::class, 'store'])->name('borrowings.store');
        Route::get('/borrowings', [UserBorrowingController::class, 'index'])->name('borrowings.index');
        Route::post('/borrowings/{borrowing}/request-return', [UserBorrowingController::class, 'requestReturn'])->name('borrowings.request-return');
    });
