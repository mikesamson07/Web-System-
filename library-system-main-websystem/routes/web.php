<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BorrowController;

Route::get('/register', [AuthController::class, 'showRegister'])
    ->name('register');
Route::post('/register', [AuthController::class, 'register'])
    ->name('register.store');
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');
Route::post('/login', [AuthController::class, 'login'])
    ->name('login.store');
Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');


Route::get('/', function () {
    return view('welcome');
});

Route::resource('books', BookController::class);

Route::middleware('auth')->group(function () {
    Route::resource('books', BookController::class)
        ->except(['destroy']);
    // any other route that changes data goes in here too

    Route::get('/my-books', [BorrowController::class, 'mine'])
        ->name('books.mine');
    Route::post('/books/{book}/borrow', [BorrowController::class, 'borrow'])
        ->name('books.borrow');
    Route::post('/books/{book}/return', [BorrowController::class, 'giveBack'])
        ->name('books.return');
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::delete('/books/{book}', [BookController::class, 'destroy'])
        ->name('books.destroy');
});
