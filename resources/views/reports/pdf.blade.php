
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <title>Laporan Peminjaman Perpustakaan</title>

    <style>
        body {
            font-family: sans-serif;
            font-size: 11px;
        }

        h2, p {
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #333;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #212529;
            color: white;
        }
    </style>
</head>

<body>

    <h2>LAPORAN PEMINJAMAN PERPUSTAKAAN</h2>

    <p>
        Tanggal Cetak: {{ now()->format('d-m-Y H:i') }}
    </p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nomor Anggota</th>
                <th>Nama Anggota</th>
                <th>Kode Buku</th>
                <th>Judul Buku</th>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Kembali</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            @forelse($loans as $loan)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $loan->member->nomor_anggota }}</td>
                    <td>{{ $loan->member->nama }}</td>
                    <td>{{ $loan->book->kode_buku }}</td>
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
                    <td colspan="8">Belum ada data peminjaman.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>
