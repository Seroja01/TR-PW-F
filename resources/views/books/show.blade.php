
@extends('layouts.app')

@section('title', 'Detail Buku')

@section('content')

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <h4 class="fw-bold mb-4">Detail Buku</h4>

        <table class="table">
            <tr>
                <th width="180">Kode Buku</th>
                <td>{{ $book->kode_buku }}</td>
            </tr>
            <tr>
                <th>Judul Buku</th>
                <td>{{ $book->judul }}</td>
            </tr>
            <tr>
                <th>Kategori</th>
                <td>{{ $book->category->nama_kategori }}</td>
            </tr>
            <tr>
                <th>Penulis</th>
                <td>{{ $book->penulis }}</td>
            </tr>
            <tr>
                <th>Penerbit</th>
                <td>{{ $book->penerbit ?? '-' }}</td>
            </tr>
            <tr>
                <th>Tahun Terbit</th>
                <td>{{ $book->tahun_terbit ?? '-' }}</td>
            </tr>
            <tr>
                <th>Stok</th>
                <td>{{ $book->stok }}</td>
            </tr>
        </table>

        <a href="{{ route('books.edit', $book->id) }}"
           class="btn btn-warning">
            Edit
        </a>

        <a href="{{ route('books.index') }}"
           class="btn btn-secondary">
            Kembali
        </a>

    </div>
</div>

@endsection
