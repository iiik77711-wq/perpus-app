<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $books = Book::when($request->search, function ($query, $search) {
            $query->where('judul', 'like', "%{$search}%")
                ->orWhere('pengarang', 'like', "%{$search}%")
                ->orWhere('penerbit', 'like', "%{$search}%");
        })->latest()->paginate(10)->withQueryString();

        return inertia('Books/Index', [
            'books' => $books,
            'search' => $request->search,
        ]);
    }

    public function search(Request $request)
    {
        $katakunci = trim($request->query('q', ''));

        $books = Book::query()
            ->when($katakunci !== '', function ($query) use ($katakunci) {
                $query->where(function ($q) use ($katakunci) {
                    $q->where('judul', 'like', "%{$katakunci}%")
                      ->orWhere('pengarang', 'like', "%{$katakunci}%")
                      ->orWhere('penerbit', 'like', "%{$katakunci}%");
                });
            })
            ->latest()
            ->limit(10)
            ->get(['id', 'kode_buku', 'judul', 'pengarang', 'penerbit', 'stok']);

        return response()->json($books);
    }

    public function cekKode(Request $request)
    {
        $kodeBuku = trim($request->query('kode_buku', ''));

        if ($kodeBuku === '') {
            return response()->json([
                'tersedia' => true,
            ]);
        }

        $sudahDipakai = Book::where('kode_buku', $kodeBuku)->exists();

        return response()->json([
            'tersedia' => ! $sudahDipakai,
        ]);
    }

    public function create()
    {
        return inertia('Books/Create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_buku' => 'required|max:50|unique:books',
            'judul' => 'required|max:255',
            'pengarang' => 'required|max:255',
            'penerbit' => 'required|max:255',
            'tahun' => 'required|digits:4',
            'stok' => 'required|integer|min:0',
        ]);

        Book::create($validated);

        return redirect()->route('books.index')->with('success', 'Buku berhasil ditambahkan');
    }

    public function show(Book $book)
    {
        //
    }

    public function edit(Book $book)
    {
        return inertia('Books/Edit', [
            'book' => $book,
        ]);
    }

    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'kode_buku' => 'required|max:50|unique:books,kode_buku,' . $book->id,
            'judul' => 'required|max:255',
            'pengarang' => 'required|max:255',
            'penerbit' => 'required|max:255',
            'tahun' => 'required|digits:4',
            'stok' => 'required|integer|min:0',
        ]);

        $book->update($validated);

        return redirect()->route('books.index')->with('success', 'Buku berhasil diperbarui');
    }

    public function destroy(Book $book)
    {
        $book->delete();

        return redirect()->route('books.index')->with('success', 'Buku berhasil dihapus');
    }
}