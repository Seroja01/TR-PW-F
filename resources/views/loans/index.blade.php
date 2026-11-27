@extends('layouts.app')

@section('title', 'Data Peminjaman')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold">Data Peminjaman</h3>
        <p class="text-muted mb-0">Kelola transaksi peminjaman dan pengembalian buku.</p>
    </div>

    <a href="{{ route('loans.create') }}" class="btn btn-primary">
        + Tambah Peminjaman
    </a>
</div>

{{-- FORM PENCARIAN & FILTER --}}
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
        <form action="{{ route('loans.index') }}" method="GET" class="row g-2 align-items-end">

            <div class="col-12 col-md-4">
                <label for="q" class="form-label small mb-1">Cari</label>
                <input type="text" name="q" id="q" value="{{ request('q') }}"
                       class="form-control" placeholder="Nama anggota atau judul buku...">
            </div>

            <div class="col-12 col-md-2">
                <label for="status" class="form-label small mb-1">Status</label>
                <select name="status" id="status" class="form-select">
                    <option value="">Semua</option>
                    <option value="dipinjam" {{ request('status') == 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                    <option value="dikembalikan" {{ request('status') == 'dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                </select>
            </div>

            <div class="col-6 col-md-2">
                <label for="dari" class="form-label small mb-1">Pinjam dari</label>
                <input type="date" name="dari" id="dari" value="{{ request('dari') }}" class="form-control">
            </div>

            <div class="col-6 col-md-2">
                <label for="sampai" class="form-label small mb-1">Sampai</label>
                <input type="date" name="sampai" id="sampai" value="{{ request('sampai') }}" class="form-control">
            </div>

            <div class="col-12 col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-fill">Cari</button>
                <a href="{{ route('loans.index') }}" class="btn btn-outline-secondary flex-fill">Reset</a>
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
                        <th>Anggota</th>
                        <th>Buku</th>
                        <th>Tanggal Pinjam</th>
                        <th>Tanggal Kembali</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($loans as $loan)
                        <tr>
                            <td>{{ $loans->firstItem() + $loop->index }}</td>
                            <td>{{ $loan->member->nama }}</td>
                            <td>{{ $loan->book->judul }}</td>

                            <td>{{ $loan->tanggal_pinjam->format('d-m-Y') }}</td>

                            <td>
                                {{ $loan->tanggal_kembali
                                    ? $loan->tanggal_kembali->format('d-m-Y')
                                    : '-' }}
                            </td>

                            <td>
                                @if($loan->status == 'dipinjam')
                                    <span class="badge bg-warning text-dark">Dipinjam</span>
                                @else
                                    <span class="badge bg-success">Dikembalikan</span>
                                @endif
                            </td>

                            <td>
                                @if($loan->status == 'dipinjam')
                                    <form action="{{ route('loans.return', $loan->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Konfirmasi pengembalian buku?')">

                                        @csrf
                                        @method('PATCH')

                                        <button type="submit" class="btn btn-sm btn-success">
                                            Kembalikan
                                        </button>
                                    </form>
                                @else
                                    <span class="text-muted">Selesai</span>
                                @endif
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                @if(request()->hasAny(['q', 'status', 'dari', 'sampai']))
                                    Tidak ada peminjaman yang cocok dengan pencarian.
                                @else
                                    Belum ada transaksi peminjaman.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        {{ $loans->links() }}

    </div>
</div>

@endsection
