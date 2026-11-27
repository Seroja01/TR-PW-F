
@extends('layouts.app')

@section('title', 'Tambah Peminjaman')

@section('content')

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <h4 class="fw-bold mb-4">Form Peminjaman Buku</h4>

        <form action="{{ route('loans.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Anggota Perpustakaan</label>

                <select name="member_id"
                    class="form-select @error('member_id') is-invalid @enderror">

                    <option value="">-- Pilih Anggota --</option>

                    @foreach($members as $member)
                        <option value="{{ $member->id }}"
                            {{ old('member_id') == $member->id ? 'selected' : '' }}>
                            {{ $member->nomor_anggota }} - {{ $member->nama }}
                        </option>
                    @endforeach

                </select>

                @error('member_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Buku yang Dipinjam</label>

                <select name="book_id"
                    class="form-select @error('book_id') is-invalid @enderror">

                    <option value="">-- Pilih Buku --</option>

                    @foreach($books as $book)
                        <option value="{{ $book->id }}"
                            {{ old('book_id') == $book->id ? 'selected' : '' }}>
                            {{ $book->kode_buku }} - {{ $book->judul }}
                            (Stok: {{ $book->stok }})
                        </option>
                    @endforeach

                </select>

                @error('book_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Tanggal Peminjaman</label>

                <input type="date"
                    name="tanggal_pinjam"
                    class="form-control @error('tanggal_pinjam') is-invalid @enderror"
                    value="{{ old('tanggal_pinjam', date('Y-m-d')) }}">

                @error('tanggal_pinjam')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">
                Simpan Peminjaman
            </button>

            <a href="{{ route('loans.index') }}"
                class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>
</div>

@endsection
