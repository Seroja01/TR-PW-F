<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Loan;
use App\Models\Member;
use Illuminate\Database\Seeder;

class LoanSeeder extends Seeder
{
    public function run(): void
    {
        // Cegah data dobel dan stok berkurang dua kali kalau seeder dijalankan ulang.
        if (Loan::count() > 0) {
            return;
        }

        // [nomor_anggota, kode_buku, hari_lalu_dipinjam, hari_lalu_dikembalikan|null]
        $loans = [
            // Sudah dikembalikan
            ['AGT-001', 'BK-001', 30, 23],
            ['AGT-002', 'BK-004', 28, 21],
            ['AGT-003', 'BK-007', 25, 18],
            ['AGT-005', 'BK-010', 20, 14],

            // Masih dipinjam
            ['AGT-004', 'BK-002', 10, null],
            ['AGT-006', 'BK-005', 8,  null],
            ['AGT-007', 'BK-011', 6,  null],
            ['AGT-008', 'BK-012', 5,  null], // stok jadi 0 -> "Habis"
            ['AGT-001', 'BK-003', 3,  null],
            ['AGT-002', 'BK-008', 1,  null],
        ];

        foreach ($loans as [$nomor, $kode, $hariPinjam, $hariKembali]) {
            $member = Member::where('nomor_anggota', $nomor)->firstOrFail();
            $book   = Book::where('kode_buku', $kode)->firstOrFail();

            Loan::create([
                'member_id'       => $member->id,
                'book_id'         => $book->id,
                'tanggal_pinjam'  => now()->subDays($hariPinjam)->toDateString(),
                'tanggal_kembali' => $hariKembali !== null
                    ? now()->subDays($hariKembali)->toDateString()
                    : null,
                'status'          => $hariKembali !== null ? 'dikembalikan' : 'dipinjam',
            ]);

            // Buku yang masih dipinjam mengurangi stok.
            if ($hariKembali === null) {
                $book->decrement('stok');
            }
        }
    }
}
