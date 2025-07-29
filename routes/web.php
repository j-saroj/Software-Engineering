<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AuthorController;

Route::get('/', function () {
    return view('frontend.index');
});

Route::middleware(['auth'])->group(function () {
    // Define routes for the BookController
    Route::resource('books', BookController::class);
    Route::delete('books/{book}/images/{image}', [BookController::class, 'detachImage'])->name('books.detach-image');
    Route::resource('authors', AuthorController::class);
    Route::get('/search', [BookController::class, 'search'])->name('books.search');
    Route::get('/search', [AuthorController::class, 'search'])->name('authors.search');

});
// Additional routes can be added here as needed
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'loginPost'])->name('login');
    Route::get('/register', [AuthController::class, 'register'])->name('register'); // Assuming you have a register method in AuthController
Route::get('/logout', [AuthController::class, 'logout'])->name('logout'); // Assuming you have a logout method in AuthController
