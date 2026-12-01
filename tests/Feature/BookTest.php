<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Category;
use App\Models\Loan;
use App\Models\Member;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookTest extends TestCase
{
    use RefreshDatabase;

    private function login(): void
    {
        $this->actingAs(User::factory()->create());
    }

    private function dataBuku(array $override = []): array
    {
        $kategori = Category::firstOrCreate(['nama_kategori' => 'Fiksi']);

        return array_merge([
            'category_id'  => $kategori->id,
            'kode_buku'    => 'BK-900',
            'judul'        => 'Buku Uji',
            'penulis'      => 'Penulis Uji',
            'penerbit'     => 'Penerbit Uji',
            'tahun_terbit' => 2020,
            'stok'         => 3,
        ], $override);
    }

    public function test_daftar_buku_tampil(): void
    {
        $this->login();
        Book::create($this->dataBuku(['judul' => 'Judul Terlihat']));

        $this->get('/books')->assertOk()->assertSee('Judul Terlihat');
    }

    public function test_tambah_buku_berhasil(): void
    {
        $this->login();

        $this->post('/books', $this->dataBuku())
            ->assertRedirect(route('books.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('books', ['kode_buku' => 'BK-900', 'judul' => 'Buku Uji']);
    }

    public function test_tambah_buku_gagal_jika_field_wajib_kosong(): void
    {
        $this->login();

        $this->post('/books', [])
            ->assertSessionHasErrors(['category_id', 'kode_buku', 'judul', 'penulis', 'stok']);

        $this->assertDatabaseCount('books', 0);
    }

    public function test_kode_buku_tidak_boleh_kembar(): void
    {
        $this->login();
        Book::create($this->dataBuku());

        $this->post('/books', $this->dataBuku(['judul' => 'Judul Lain']))
            ->assertSessionHasErrors('kode_buku');

        $this->assertDatabaseCount('books', 1);
    }

    public function test_stok_tidak_boleh_negatif(): void
    {
        $this->login();

        $this->post('/books', $this->dataBuku(['stok' => -1]))
            ->assertSessionHasErrors('stok');
    }

    public function test_tahun_terbit_tidak_boleh_di_luar_batas_kolom_year(): void
    {
        $this->login();

        // Kolom YEAR MySQL hanya 1901-2155; tahun 1500 harus ditolak validasi.
        $this->post('/books', $this->dataBuku(['tahun_terbit' => 1500]))
            ->assertSessionHasErrors('tahun_terbit');
    }

    public function test_ubah_buku_berhasil(): void
    {
        $this->login();
        $buku = Book::create($this->dataBuku());

        $this->put("/books/{$buku->id}", $this->dataBuku(['judul' => 'Judul Baru']))
            ->assertRedirect(route('books.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('books', ['id' => $buku->id, 'judul' => 'Judul Baru']);
    }

    public function test_ubah_buku_boleh_pakai_kode_buku_miliknya_sendiri(): void
    {
        $this->login();
        $buku = Book::create($this->dataBuku());

        $this->put("/books/{$buku->id}", $this->dataBuku(['stok' => 10]))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('books', ['id' => $buku->id, 'stok' => 10]);
    }

    public function test_hapus_buku_tanpa_riwayat_berhasil(): void
    {
        $this->login();
        $buku = Book::create($this->dataBuku());

        $this->delete("/books/{$buku->id}")->assertSessionHas('success');

        $this->assertDatabaseMissing('books', ['id' => $buku->id]);
    }

    public function test_hapus_buku_yang_punya_riwayat_peminjaman_ditolak(): void
    {
        $this->login();
        $buku    = Book::create($this->dataBuku());
        $anggota = Member::create(['nomor_anggota' => 'AGT-900', 'nama' => 'Anggota Uji']);

        Loan::create([
            'member_id'      => $anggota->id,
            'book_id'        => $buku->id,
            'tanggal_pinjam' => now()->toDateString(),
            'status'         => 'dipinjam',
        ]);

        $this->delete("/books/{$buku->id}")->assertSessionHas('error');

        $this->assertDatabaseHas('books', ['id' => $buku->id]);
    }

    public function test_cari_dan_filter_status_buku(): void
    {
        $this->login();
        Book::create($this->dataBuku(['kode_buku' => 'BK-901', 'judul' => 'Buku Ada', 'stok' => 2]));
        Book::create($this->dataBuku(['kode_buku' => 'BK-902', 'judul' => 'Buku Kosong', 'stok' => 0]));

        $this->get('/books?status=habis')
            ->assertSee('Buku Kosong')
            ->assertDontSee('Buku Ada');

        $this->get('/books?q=Buku+Ada')
            ->assertSee('Buku Ada')
            ->assertDontSee('Buku Kosong');
    }

    public function test_kategori_yang_dipakai_buku_tidak_bisa_dihapus(): void
    {
        $this->login();
        $buku = Book::create($this->dataBuku());

        $this->delete("/categories/{$buku->category_id}")->assertSessionHas('error');

        $this->assertDatabaseHas('categories', ['id' => $buku->category_id]);
    }
}
