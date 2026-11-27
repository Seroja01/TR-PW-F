@extends('layouts.app')

@section('title', 'Data Anggota')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold">Data Anggota Perpustakaan</h3>
        <p class="text-muted mb-0">Kelola data anggota perpustakaan.</p>
    </div>

    <a href="{{ route('members.create') }}" class="btn btn-primary">
        + Tambah Anggota
    </a>
</div>

{{-- FORM PENCARIAN --}}
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
        <form action="{{ route('members.index') }}" method="GET" class="row g-2 align-items-end">

            <div class="col-12 col-md-9">
                <label for="q" class="form-label small mb-1">Cari anggota</label>
                <input type="text" name="q" id="q" value="{{ request('q') }}"
                       class="form-control" placeholder="Nomor anggota, nama, email, atau telepon...">
            </div>

            <div class="col-12 col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-fill">Cari</button>
                <a href="{{ route('members.index') }}" class="btn btn-outline-secondary flex-fill">Reset</a>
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
                        <th>Nomor Anggota</th>
                        <th>Nama</th>
                        <th>No. Telepon</th>
                        <th>Email</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($members as $member)
                        <tr>
                            <td>{{ $members->firstItem() + $loop->index }}</td>
                            <td>{{ $member->nomor_anggota }}</td>
                            <td class="fw-semibold">{{ $member->nama }}</td>
                            <td>{{ $member->no_telepon ?? '-' }}</td>
                            <td>{{ $member->email ?? '-' }}</td>

                            <td class="text-center">
                                <a href="{{ route('members.show', $member->id) }}"
                                   class="btn btn-sm btn-info text-white">
                                    Detail
                                </a>

                                <a href="{{ route('members.edit', $member->id) }}"
                                   class="btn btn-sm btn-warning">
                                    Edit
                                </a>

                                <form action="{{ route('members.destroy', $member->id) }}"
                                      method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-sm btn-danger"
                                            onclick="return confirm('Yakin ingin menghapus anggota ini?')">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                @if(request()->filled('q'))
                                    Tidak ada anggota yang cocok dengan pencarian.
                                @else
                                    Belum ada data anggota.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $members->links() }}

    </div>
</div>

@endsection
