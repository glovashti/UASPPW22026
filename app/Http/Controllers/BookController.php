<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $batas = 10;

        // Sorting ASC / DESC
        $allowedSorts = ['id', 'judul', 'penulis', 'harga', 'tgl_terbit']; // BUG: 'tanggal' seharusnya 'tgl_terbit'
        $sort = in_array($request->get('sort'), $allowedSorts) ? $request->get('sort') : 'id';

        $direction = $request->get('direction') === 'desc' ? 'desc' : 'asc';

        $books = Book::orderBy($sort, $direction)->paginate($batas)->withQueryString();

        $totalBuku = Book::count();
        $totalHarga = Book::sum('harga');

        return view('book.index', compact('books', 'sort', 'direction', 'totalBuku', 'totalHarga'));
    }

    public function create()
    {
        return view('book.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul'      => 'required|string',
            'penulis'    => 'required|string',
            'harga'      => 'required|numeric',
            'tgl_terbit' => 'required|date',
            'cover'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $book = new Book();
        $book->judul = $request->judul;
        $book->penulis = $request->penulis;
        $book->harga = $request->harga;
        $book->tgl_terbit = $request->tgl_terbit;

        if ($request->hasFile('cover')) {
            $book->cover = $request->file('cover')->store('covers', 'public');
        }

        $book->save();

        return redirect()->route('book.index')->with('pesan', 'Data buku berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $book = Book::find($id);
        return view('book.edit', compact('book'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'judul'      => 'required|string',
            'penulis'    => 'required|string',
            'harga'      => 'required|numeric',
            'tgl_terbit' => 'required|date',
            'cover'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $book = Book::find($id);
        $book->judul = $request->judul;
        $book->penulis = $request->penulis;
        $book->harga = $request->harga;
        $book->tgl_terbit = $request->tgl_terbit;

        if ($request->hasFile('cover')) {
            $book->cover = $request->file('cover')->store('covers', 'public');
        }

        $book->save();

        return redirect()->route('book.index')->with('pesan', 'Data buku berhasil diubah!');
    }

    public function destroy($id)
    {
        $book = Book::find($id);
        $book->delete();

        return redirect()->route('book.index')->with('pesan', 'Data buku berhasil dihapus!');
    }

    public function search(Request $request)
    {
        $batas = 5;
        $cari  = $request->kata;

        $books = Book::where('judul', 'like', "%" . $cari . "%")
                     ->orWhere('penulis', 'like', "%" . $cari . "%")
                     ->paginate($batas)->withQueryString();

        $jumlah_buku = $books->total();
        $no          = $batas * ($books->currentPage() - 1);

        return view('book.search', compact('books', 'no', 'cari', 'jumlah_buku'));
    }
}
