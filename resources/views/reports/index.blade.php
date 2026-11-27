
@extends('layouts.app')

@section('title', 'Laporan Peminjaman')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold">Laporan Peminjaman</h3>
        <p class="text-muted">Ringkasan transaksi perpustakaan.</p>
    </div>

    <a href="{{ route('reports.download') }}" class="btn btn-danger">
        Unduh PDF
    </a>
</div>

<div class="row g-3 mb-4">

    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h6 class="text-muted">Total Peminjaman</h6>
                <h3 class="fw-bold">{{ $totalLoans }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h6 class="text-muted">Sedang Dipinjam</h6>
                <h3 class="fw-bold text-warning">{{ $activeLoans }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h6 class="text-muted">Sudah Dikembalikan</h6>
                <h3 class="fw-bold text-success">{{ $returnedLoans }}</h3>
            </div>
        </div>
    </div>

</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-hover align-middle">

                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Anggota</th>
                        <th>Buku</th>
                        <th>Tanggal Pinjam</th>
                        <th>Tanggal Kembali</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($loans as $loan)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $loan->member->nama }}</td>
                            <td>{{ $loan->book->judul }}</td>
                            <td>{{ $loan->tanggal_pinjam->format('d-m-Y') }}</td>
                            <td>
                                {{ $loan->tanggal_kembali
                                    ? $loan->tanggal_kembali->format('d-m-Y')
                                    : '-' }}
                            </td>
                            <td>{{ ucfirst($loan->status) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">
                                Belum ada data peminjaman.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

    </div>
</div>

@endsection
