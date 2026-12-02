<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\MemberController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('members.index');
});

Route::get('/dashboard', function () {
    return redirect()->route('members.index');
})->middleware(['auth'])->name('dashboard');

Route::middleware(['auth'])->group(function () {
    // Route AJAX (JSON): harus di atas Route::resource
    Route::get('books/search', [BookController::class, 'search'])->name('books.search');
    Route::get('books/cek-kode', [BookController::class, 'cekKode'])->name('books.cek-kode');
    Route::get('members/search', [MemberController::class, 'search'])->name('members.search');
    Route::get('members/cek-nis', [MemberController::class, 'cekNis'])->name('members.cek-nis');

    // CRUD
    Route::resource('books', BookController::class);
    Route::resource('members', MemberController::class);
});
