<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['nama_kategori' => 'Fiksi',              'deskripsi' => 'Novel dan cerita rekaan.'],
            ['nama_kategori' => 'Sains & Teknologi',  'deskripsi' => 'Buku ilmu pengetahuan, komputer, dan teknologi.'],
            ['nama_kategori' => 'Sejarah',            'deskripsi' => 'Buku sejarah dunia dan Indonesia.'],
            ['nama_kategori' => 'Pengembangan Diri',  'deskripsi' => 'Buku motivasi, kebiasaan, dan filsafat praktis.'],
            ['nama_kategori' => 'Biografi',           'deskripsi' => 'Kisah hidup tokoh.'],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['nama_kategori' => $category['nama_kategori']],
                ['deskripsi' => $category['deskripsi']]
            );
        }
    }
}
