<?php

namespace Database\Seeders;

use App\Models\Member;
use Illuminate\Database\Seeder;

class MemberSeeder extends Seeder
{
    public function run(): void
    {
        // Semua data fiktif.
        $members = [
            ['AGT-001', 'Budi Santoso',     'Jl. Melati No. 12, Semarang',     '081234567001', 'budi.santoso@example.com'],
            ['AGT-002', 'Siti Aminah',      'Jl. Kenanga No. 5, Semarang',     '081234567002', 'siti.aminah@example.com'],
            ['AGT-003', 'Agus Prasetyo',    'Jl. Mawar No. 8, Ungaran',        '081234567003', 'agus.prasetyo@example.com'],
            ['AGT-004', 'Dewi Lestari',     'Jl. Anggrek No. 21, Semarang',    '081234567004', 'dewi.lestari@example.com'],
            ['AGT-005', 'Rizky Maulana',    'Jl. Dahlia No. 3, Salatiga',      '081234567005', 'rizky.maulana@example.com'],
            ['AGT-006', 'Putri Wulandari',  'Jl. Cempaka No. 17, Semarang',    '081234567006', 'putri.wulandari@example.com'],
            ['AGT-007', 'Fajar Nugroho',    'Jl. Flamboyan No. 9, Ambarawa',   '081234567007', 'fajar.nugroho@example.com'],
            ['AGT-008', 'Maya Anggraini',   'Jl. Teratai No. 30, Semarang',    '081234567008', 'maya.anggraini@example.com'],
        ];

        foreach ($members as [$nomor, $nama, $alamat, $telepon, $email]) {
            Member::updateOrCreate(
                ['nomor_anggota' => $nomor],
                [
                    'nama'       => $nama,
                    'alamat'     => $alamat,
                    'no_telepon' => $telepon,
                    'email'      => $email,
                ]
            );
        }
    }
}
