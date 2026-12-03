<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\MemberController;
use App\Models\Book;
use App\Models\Member;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth'])->group(function () {

    Route::get('/', function () {
        return inertia('Dashboard', [
            'totalBooks' => Book::count(),
            'totalStock' => Book::sum('stok'),
            'totalMembers' => Member::count(),
            'availableBooks' => Book::where('stok', '>', 0)->count(),
            'outOfStock' => Book::where('stok', 0)->count(),
            'recentBooks' => Book::latest()
                ->take(50)
                ->get([
                    'id',
                    'kode_buku',
                    'judul',
                    'pengarang',
                    'penerbit',
                    'tahun',
                    'stok'
                ]),
        ]);
    })->name('dashboard');

    Route::get('books/search', [BookController::class, 'search'])->name('books.search');
    Route::get('books/cek-kode', [BookController::class, 'cekKode'])->name('books.cek-kode');
    Route::get('members/search', [MemberController::class, 'search'])->name('members.search');
    Route::get('members/cek-nis', [MemberController::class, 'cekNis'])->name('members.cek-nis');

    Route::resource('books', BookController::class);
    Route::resource('members', MemberController::class);
});
