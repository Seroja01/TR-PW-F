
@extends('layouts.app')

@section('title', 'Detail Kategori')

@section('content')

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <h4 class="fw-bold mb-4">Detail Kategori Buku</h4>

        <table class="table">
            <tr>
                <th width="180">Nama Kategori</th>
                <td>{{ $category->nama_kategori }}</td>
            </tr>

            <tr>
                <th>Deskripsi</th>
                <td>{{ $category->deskripsi ?? '-' }}</td>
            </tr>

            <tr>
                <th>Dibuat</th>
                <td>{{ $category->created_at->format('d-m-Y H:i') }}</td>
            </tr>

            <tr>
                <th>Terakhir Diubah</th>
                <td>{{ $category->updated_at->format('d-m-Y H:i') }}</td>
            </tr>
        </table>

        <a href="{{ route('categories.edit', $category->id) }}"
           class="btn btn-warning">
            Edit
        </a>

        <a href="{{ route('categories.index') }}"
           class="btn btn-secondary">
            Kembali
        </a>

    </div>
</div>

@endsection
