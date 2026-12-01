<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        // Stok di sini = stok awal. LoanSeeder akan mengurangi stok
        // untuk buku yang berstatus "dipinjam".
        $books = [
            ['Fiksi', 'BK-001', 'Laskar Pelangi', 'Andrea Hirata', 'Bentang Pustaka', 2005, 5],
            ['Fiksi', 'BK-002', 'Bumi Manusia', 'Pramoedya Ananta Toer', 'Hasta Mitra', 1980, 4],
            ['Fiksi', 'BK-003', 'Negeri 5 Menara', 'A. Fuadi', 'Gramedia Pustaka Utama', 2009, 4],

            ['Sains & Teknologi', 'BK-004', 'Clean Code', 'Robert C. Martin', 'Prentice Hall', 2008, 3],
            ['Sains & Teknologi', 'BK-005', 'The Pragmatic Programmer', 'Andrew Hunt & David Thomas', 'Addison-Wesley', 1999, 3],
            ['Sains & Teknologi', 'BK-006', 'A Brief History of Time', 'Stephen Hawking', 'Bantam Books', 1988, 2],

            ['Sejarah', 'BK-007', 'Sapiens', 'Yuval Noah Harari', 'Harper', 2015, 4],
            ['Sejarah', 'BK-008', 'Sejarah Indonesia Modern', 'M.C. Ricklefs', 'Serambi', 2008, 3],

            ['Pengembangan Diri', 'BK-009', 'Pendidikan Kaum Tertindas', 'Paulo Freire', 'LP3ES', 1985, 2],
            ['Pengembangan Diri', 'BK-010', 'Filosofi Teras', 'Henry Manampiring', 'Kompas', 2018, 5],
            ['Pengembangan Diri', 'BK-011', 'Atomic Habits', 'James Clear', 'Avery', 2018, 4],

            // Stok awal 1 -> setelah dipinjam jadi 0 (status "Habis").
            ['Biografi', 'BK-012', 'Habibie & Ainun', 'B.J. Habibie', 'THC Mandiri', 2010, 1],
        ];

        foreach ($books as [$kategori, $kode, $judul, $penulis, $penerbit, $tahun, $stok]) {
            $category = Category::where('nama_kategori', $kategori)->firstOrFail();

            Book::updateOrCreate(
                ['kode_buku' => $kode],
                [
                    'category_id'  => $category->id,
                    'judul'        => $judul,
                    'penulis'      => $penulis,
                    'penerbit'     => $penerbit,
                    'tahun_terbit' => $tahun,
                    'stok'         => $stok,
                ]
            );
        }
    }
}
