
@extends('layouts.app')

@section('title', 'Tambah Buku')

@section('content')

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <h4 class="fw-bold mb-4">Tambah Buku Baru</h4>

        <form action="{{ route('books.store') }}" method="POST">
            @csrf

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label class="form-label">Kode Buku</label>

                    <input type="text"
                           name="kode_buku"
                           class="form-control @error('kode_buku') is-invalid @enderror"
                           value="{{ old('kode_buku') }}"
                           placeholder="Contoh: BK001">

                    @error('kode_buku')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Judul Buku</label>

                    <input type="text"
                           name="judul"
                           class="form-control @error('judul') is-invalid @enderror"
                           value="{{ old('judul') }}"
                           placeholder="Masukkan judul buku">

                    @error('judul')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Kategori Buku</label>

                    <select name="category_id"
                            class="form-select @error('category_id') is-invalid @enderror">

                        <option value="">-- Pilih Kategori --</option>

                        @foreach($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->nama_kategori }}
                            </option>
                        @endforeach

                    </select>

                    @error('category_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Penulis</label>

                    <input type="text"
                           name="penulis"
                           class="form-control @error('penulis') is-invalid @enderror"
                           value="{{ old('penulis') }}"
                           placeholder="Nama penulis">

                    @error('penulis')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Penerbit</label>

                    <input type="text"
                           name="penerbit"
                           class="form-control @error('penerbit') is-invalid @enderror"
                           value="{{ old('penerbit') }}"
                           placeholder="Nama penerbit">

                    @error('penerbit')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Tahun Terbit</label>

                    <input type="number"
                           name="tahun_terbit"
                           class="form-control @error('tahun_terbit') is-invalid @enderror"
                           value="{{ old('tahun_terbit') }}"
                           placeholder="Contoh: 2024">

                    @error('tahun_terbit')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Stok Buku</label>

                    <input type="number"
                           name="stok"
                           class="form-control @error('stok') is-invalid @enderror"
                           value="{{ old('stok', 0) }}"
                           min="0">

                    @error('stok')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <button type="submit" class="btn btn-primary">
                Simpan Buku
            </button>

            <a href="{{ route('books.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>
</div>

@endsection
