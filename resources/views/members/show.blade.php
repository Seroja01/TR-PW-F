
@extends('layouts.app')

@section('title', 'Detail Anggota')

@section('content')

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <h4 class="fw-bold mb-4">Detail Anggota Perpustakaan</h4>

        <table class="table">
            <tr>
                <th width="180">Nomor Anggota</th>
                <td>{{ $member->nomor_anggota }}</td>
            </tr>

            <tr>
                <th>Nama Lengkap</th>
                <td>{{ $member->nama }}</td>
            </tr>

            <tr>
                <th>Alamat</th>
                <td>{{ $member->alamat ?? '-' }}</td>
            </tr>

            <tr>
                <th>Nomor Telepon</th>
                <td>{{ $member->no_telepon ?? '-' }}</td>
            </tr>

            <tr>
                <th>Email</th>
                <td>{{ $member->email ?? '-' }}</td>
            </tr>

            <tr>
                <th>Tanggal Terdaftar</th>
                <td>{{ $member->created_at->format('d-m-Y H:i') }}</td>
            </tr>
        </table>

        <a href="{{ route('members.edit', $member->id) }}"
           class="btn btn-warning">
            Edit
        </a>

        <a href="{{ route('members.index') }}"
           class="btn btn-secondary">
            Kembali
        </a>

    </div>
</div>

@endsection
