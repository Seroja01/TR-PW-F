
@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<div class="mb-4">
    <h2 class="fw-bold">Dashboard Perpustakaan</h2>
    <p class="text-muted">
        Selamat datang di Sistem Informasi Perpustakaan.
    </p>
</div>

<div class="row g-4">

    <!-- Total Buku -->
    <div class="col-md-6 col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <h6 class="text-muted">Total Judul Buku</h6>
                <h2 class="fw-bold text-primary">
                    {{ $totalBooks }}
                </h2>
                <small class="text-muted">Koleksi buku perpustakaan</small>
            </div>
        </div>
    </div>

    <!-- Total Anggota -->
    <div class="col-md-6 col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <h6 class="text-muted">Total Anggota</h6>
                <h2 class="fw-bold text-success">
                    {{ $totalMembers }}
                </h2>
                <small class="text-muted">Anggota terdaftar</small>
            </div>
        </div>
    </div>

    <!-- Total Peminjaman -->
    <div class="col-md-6 col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <h6 class="text-muted">Total Peminjaman</h6>
                <h2 class="fw-bold text-warning">
                    {{ $totalLoans }}
                </h2>
                <small class="text-muted">Seluruh transaksi peminjaman</small>
            </div>
        </div>
    </div>

    <!-- Peminjaman Aktif -->
    <div class="col-md-6 col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <h6 class="text-muted">Sedang Dipinjam</h6>
                <h2 class="fw-bold text-danger">
                    {{ $activeLoans }}
                </h2>
                <small class="text-muted">Buku belum dikembalikan</small>
            </div>
        </div>
    </div>

    <!-- Stok Tersedia -->
    <div class="col-md-6 col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <h6 class="text-muted">Total Stok Tersedia</h6>
                <h2 class="fw-bold text-info">
                    {{ $availableStock }}
                </h2>
                <small class="text-muted">Jumlah eksemplar tersedia</small>
            </div>
        </div>
    </div>

    <!-- Total Kategori -->
    <div class="col-md-6 col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <h6 class="text-muted">Total Kategori</h6>
                <h2 class="fw-bold text-secondary">
                    {{ $totalCategories }}
                </h2>
                <small class="text-muted">Kategori koleksi buku</small>
            </div>
        </div>
    </div>

</div>

<div class="card border-0 shadow-sm mt-4">
    <div class="card-body">

        <h5 class="fw-bold mb-3">Menu Pengelolaan</h5>

        <div class="d-flex flex-wrap gap-2">

            <a href="{{ route('categories.index') }}"
               class="btn btn-outline-dark">
                Kelola Kategori
            </a>

            <a href="{{ route('books.index') }}"
               class="btn btn-outline-primary">
                Kelola Buku
            </a>

            <a href="{{ route('members.index') }}"
               class="btn btn-outline-success">
                Kelola Anggota
            </a>

            <a href="{{ route('loans.index') }}"
               class="btn btn-outline-warning">
                Kelola Peminjaman
            </a>

        </div>

    </div>
</div>

@endsection
