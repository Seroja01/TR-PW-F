<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Category;
use App\Models\Loan;
use App\Models\Member;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoanTest extends TestCase
{
    use RefreshDatabase;

    private function siapkan(int $stok = 3): array
    {
        $this->actingAs(User::factory()->create());

        $kategori = Category::create(['nama_kategori' => 'Fiksi']);
        $buku = Book::create([
            'category_id' => $kategori->id,
            'kode_buku'   => 'BK-800',
            'judul'       => 'Buku Pinjam',
            'penulis'     => 'Penulis',
            'stok'        => $stok,
        ]);
        $anggota = Member::create(['nomor_anggota' => 'AGT-800', 'nama' => 'Peminjam']);

        return [$buku, $anggota];
    }

    public function test_peminjaman_berhasil_dan_stok_berkurang(): void
    {
        [$buku, $anggota] = $this->siapkan(3);

        $this->post('/loans', [
            'member_id'      => $anggota->id,
            'book_id'        => $buku->id,
            'tanggal_pinjam' => now()->toDateString(),
        ])->assertRedirect(route('loans.index'))
          ->assertSessionHas('success');

        $this->assertDatabaseHas('loans', [
            'member_id' => $anggota->id,
            'book_id'   => $buku->id,
            'status'    => 'dipinjam',
        ]);
        $this->assertSame(2, $buku->fresh()->stok);
    }

    public function test_peminjaman_gagal_jika_stok_habis(): void
    {
        [$buku, $anggota] = $this->siapkan(0);

        $this->post('/loans', [
            'member_id'      => $anggota->id,
            'book_id'        => $buku->id,
            'tanggal_pinjam' => now()->toDateString(),
        ])->assertSessionHasErrors('book_id');

        $this->assertDatabaseCount('loans', 0);
        $this->assertSame(0, $buku->fresh()->stok);
    }

    public function test_peminjaman_gagal_jika_form_kosong(): void
    {
        $this->siapkan();

        $this->post('/loans', [])
            ->assertSessionHasErrors(['member_id', 'book_id', 'tanggal_pinjam']);
    }

    public function test_tanggal_pinjam_tidak_boleh_di_masa_depan(): void
    {
        [$buku, $anggota] = $this->siapkan();

        $this->post('/loans', [
            'member_id'      => $anggota->id,
            'book_id'        => $buku->id,
            'tanggal_pinjam' => now()->addDays(3)->toDateString(),
        ])->assertSessionHasErrors('tanggal_pinjam');

        $this->assertDatabaseCount('loans', 0);
    }

    public function test_pengembalian_berhasil_dan_stok_bertambah(): void
    {
        [$buku, $anggota] = $this->siapkan(3);

        $this->post('/loans', [
            'member_id'      => $anggota->id,
            'book_id'        => $buku->id,
            'tanggal_pinjam' => now()->toDateString(),
        ]);
        $loan = Loan::firstOrFail();

        $this->patch("/loans/{$loan->id}/return")
            ->assertRedirect(route('loans.index'))
            ->assertSessionHas('success');

        $this->assertSame('dikembalikan', $loan->fresh()->status);
        $this->assertNotNull($loan->fresh()->tanggal_kembali);
        $this->assertSame(3, $buku->fresh()->stok);
    }

    public function test_buku_tidak_bisa_dikembalikan_dua_kali(): void
    {
        [$buku, $anggota] = $this->siapkan(3);

        $this->post('/loans', [
            'member_id'      => $anggota->id,
            'book_id'        => $buku->id,
            'tanggal_pinjam' => now()->toDateString(),
        ]);
        $loan = Loan::firstOrFail();

        $this->patch("/loans/{$loan->id}/return");
        $this->patch("/loans/{$loan->id}/return")->assertSessionHasErrors('loan');

        // Stok tidak boleh lebih dari stok awal.
        $this->assertSame(3, $buku->fresh()->stok);
    }

    public function test_anggota_dengan_riwayat_peminjaman_tidak_bisa_dihapus(): void
    {
        [$buku, $anggota] = $this->siapkan();

        Loan::create([
            'member_id'      => $anggota->id,
            'book_id'        => $buku->id,
            'tanggal_pinjam' => now()->toDateString(),
            'status'         => 'dipinjam',
        ]);

        $this->delete("/members/{$anggota->id}")->assertSessionHas('error');

        $this->assertDatabaseHas('members', ['id' => $anggota->id]);
    }

    public function test_filter_status_peminjaman(): void
    {
        [$buku, $anggota] = $this->siapkan();
        $anggota2 = Member::create(['nomor_anggota' => 'AGT-801', 'nama' => 'Sudah Kembali']);

        Loan::create([
            'member_id' => $anggota->id, 'book_id' => $buku->id,
            'tanggal_pinjam' => now()->toDateString(), 'status' => 'dipinjam',
        ]);
        Loan::create([
            'member_id' => $anggota2->id, 'book_id' => $buku->id,
            'tanggal_pinjam' => now()->toDateString(),
            'tanggal_kembali' => now()->toDateString(), 'status' => 'dikembalikan',
        ]);

        $this->get('/loans?status=dipinjam')
            ->assertSee('Peminjam')
            ->assertDontSee('Sudah Kembali');
    }
}
