@extends('layouts.app')

@section('title', 'Data Buku')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold">Data Buku</h3>
        <p class="text-muted mb-0">Kelola koleksi buku perpustakaan.</p>
    </div>

    <a href="{{ route('books.create') }}" class="btn btn-primary">
        + Tambah Buku
    </a>
</div>

{{-- FORM PENCARIAN & FILTER --}}
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
        <form action="{{ route('books.index') }}" method="GET" class="row g-2 align-items-end">

            <div class="col-12 col-md-4">
                <label for="q" class="form-label small mb-1">Cari buku</label>
                <input type="text" name="q" id="q" value="{{ request('q') }}"
                       class="form-control" placeholder="Kode, judul, penulis, penerbit...">
            </div>

            <div class="col-6 col-md-3">
                <label for="category_id" class="form-label small mb-1">Kategori</label>
                <select name="category_id" id="category_id" class="form-select">
                    <option value="">Semua kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ request('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-6 col-md-2">
                <label for="status" class="form-label small mb-1">Status</label>
                <select name="status" id="status" class="form-select">
                    <option value="">Semua</option>
                    <option value="tersedia" {{ request('status') == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                    <option value="habis" {{ request('status') == 'habis' ? 'selected' : '' }}>Habis</option>
                </select>
            </div>

            <div class="col-12 col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-fill">Cari</button>
                <a href="{{ route('books.index') }}" class="btn btn-outline-secondary flex-fill">Reset</a>
            </div>

        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Kode Buku</th>
                        <th>Judul Buku</th>
                        <th>Kategori</th>
                        <th>Penulis</th>
                        <th>Penerbit</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($books as $book)
                        <tr>
                            <td>{{ $books->firstItem() + $loop->index }}</td>
                            <td>{{ $book->kode_buku }}</td>
                            <td class="fw-semibold">{{ $book->judul }}</td>
                            <td>{{ $book->category->nama_kategori }}</td>
                            <td>{{ $book->penulis }}</td>
                            <td>{{ $book->penerbit ?? '-' }}</td>
                            <td>{{ $book->stok }}</td>
                            <td>
                                @if($book->stok > 0)
                                    <span class="badge bg-success">Tersedia</span>
                                @else
                                    <span class="badge bg-danger">Habis</span>
                                @endif
                            </td>

                            <td class="text-center">
                                <a href="{{ route('books.show', $book->id) }}"
                                   class="btn btn-sm btn-info text-white">
                                    Detail
                                </a>

                                <a href="{{ route('books.edit', $book->id) }}"
                                   class="btn btn-sm btn-warning">
                                    Edit
                                </a>

                                <form action="{{ route('books.destroy', $book->id) }}"
                                      method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-sm btn-danger"
                                            onclick="return confirm('Yakin ingin menghapus buku ini?')">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">
                                @if(request()->hasAny(['q', 'category_id', 'status']))
                                    Tidak ada buku yang cocok dengan pencarian.
                                @else
                                    Belum ada data buku.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $books->links() }}

    </div>
</div>

@endsection
