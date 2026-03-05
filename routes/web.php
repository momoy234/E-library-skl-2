<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AuthorsController;
use App\Http\Controllers\BooksController;
use App\Http\Controllers\GenresController;
use Illuminate\Support\Facades\Route;

route::get('/', [AuthController::class, 'index'])->name('home');
route::middleware('guest')->group(function(){
    // auth
    route::get('/login', [AuthController::class, 'login'])->name('login');
    route::get('/register', [AuthController::class, 'register'])->name('auth.register');
    route::post('/login',[AuthController::class, 'actionLogin'])->name('action.login');
    route::post('/register', [AuthController::class, 'actionRegister'])->name('action.register');
    // end auth
});



route::middleware('auth')->group(function(){
    // route genre
route::get('/logout',[AuthController::class, 'logout'])->name('logout');
route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
Route::get('/genre', [GenresController::class, 'index'])->name('genre.index');
Route::get('/genre/create', [GenresController::class, 'create'])->name('genre.create');
Route::post('/genre/create', [GenresController::class, 'store'])->name('genre.store');
Route::get('/genre/edit/{id}', [GenresController::class, 'edit'])->name('genre.edit');
Route::PUT('/genre/edit/{id}', [GenresController::class, 'update'])->name('genre.update');
Route::DELETE('/genre/delete/{id}', [GenresController::class, 'destroy'])->name('genre.destroy');
// End route genre

// route authors

route::get('/authors', [AuthorsController::class, 'index'])->name('penulis.index');
route::get('/authors/create', [AuthorsController::class, 'create'])->name('penulis.create');
route::post('/authors/create', [AuthorsController::class, 'store'])->name('penulis.store');
route::get('/authors/show/{id}', [AuthorsController::class, 'show'])->name('penulis.show');
route::delete('/authors/delete/{id}', [AuthorsController::class, 'destroy'])->name('penulis.destroy');
route::get('/authors/edit/{id}', [AuthorsController::class, 'edit'])->name('penulis.edit');
route::put('/authors/update/{id}', [AuthorsController::class, 'update'])->name('penulis.update');

// ENd route authors

// route books
route::get('/books', [BooksController::class, 'index'])->name('books.index');
route::get('/books/create', [BooksController::class, 'create'])->name('books.create');
route::post('/books/create', [BooksController::class, 'store'])->name('books.store');
route::get('/books/detail/{id}', [BooksController::class, 'detail'])->name('books.detail');
route::get('/books/edit/{id}', [BooksController::class, 'edit'])->name('books.edit');
route::delete('books/delete/{id}', [BooksController::class, 'destroy'])->name('books.delete');
route::put('/books/update/{id}', [BooksController::class, 'update'])->name('books.update');
// END books
});















