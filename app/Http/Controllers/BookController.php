<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $books = Book::with('category')
            // cari di kode, judul, penulis, atau penerbit
            ->when($request->filled('q'), function ($query) use ($request) {
                $kata = $request->q;

                $query->where(function ($sub) use ($kata) {
                    $sub->where('kode_buku', 'like', "%{$kata}%")
                        ->orWhere('judul', 'like', "%{$kata}%")
                        ->orWhere('penulis', 'like', "%{$kata}%")
                        ->orWhere('penerbit', 'like', "%{$kata}%");
                });
            })
            // filter kategori
            ->when($request->filled('category_id'), function ($query) use ($request) {
                $query->where('category_id', $request->category_id);
            })
            // filter status: tersedia = stok lebih dari 0, habis = stok 0
            ->when($request->status === 'tersedia', fn ($query) => $query->where('stok', '>', 0))
            ->when($request->status === 'habis', fn ($query) => $query->where('stok', 0))
            ->latest()
            ->paginate(10)
            ->withQueryString(); // supaya filter tidak hilang saat pindah halaman

        $categories = Category::orderBy('nama_kategori')->get();

        return view('books.index', compact('books', 'categories'));
    }

    public function create()
    {
        $categories = Category::orderBy('nama_kategori')->get();

        return view('books.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'kode_buku' => 'required|string|max:30|unique:books,kode_buku',
            'judul' => 'required|string|max:200',
            'penulis' => 'required|string|max:150',
            'penerbit' => 'nullable|string|max:150',
            'tahun_terbit' => 'nullable|integer|min:1000|max:' . date('Y'),
            'stok' => 'required|integer|min:0',
        ]);

        Book::create($validated);

        return redirect()
            ->route('books.index')
            ->with('success', 'Buku berhasil ditambahkan!');
    }

    public function show(Book $book)
    {
        $book->load('category');

        return view('books.show', compact('book'));
    }

    public function edit(Book $book)
    {
        $categories = Category::orderBy('nama_kategori')->get();

        return view('books.edit', compact('book', 'categories'));
    }

    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'kode_buku' => [
                'required',
                'string',
                'max:30',
                Rule::unique('books', 'kode_buku')
                    ->ignore($book->id),
            ],
            'judul' => 'required|string|max:200',
            'penulis' => 'required|string|max:150',
            'penerbit' => 'nullable|string|max:150',
            'tahun_terbit' => 'nullable|integer|min:1000|max:' . date('Y'),
            'stok' => 'required|integer|min:0',
        ]);

        $book->update($validated);

        return redirect()
            ->route('books.index')
            ->with('success', 'Data buku berhasil diperbarui!');
    }

    public function destroy(Book $book)
    {
        if ($book->loans()->exists()) {
            return redirect()
                ->route('books.index')
                ->with('error', 'Buku tidak bisa dihapus karena memiliki riwayat peminjaman.');
        }

        $book->delete();

        return redirect()
            ->route('books.index')
            ->with('success', 'Buku berhasil dihapus!');
    }
}
