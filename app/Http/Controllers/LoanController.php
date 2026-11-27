<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Book;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class LoanController extends Controller
{
    public function index(Request $request)
    {
        $loans = Loan::with(['member', 'book'])
            // cari nama/nomor anggota atau judul/kode buku
            ->when($request->filled('q'), function ($query) use ($request) {
                $kata = $request->q;

                $query->where(function ($sub) use ($kata) {
                    $sub->whereHas('member', function ($m) use ($kata) {
                        $m->where('nama', 'like', "%{$kata}%")
                          ->orWhere('nomor_anggota', 'like', "%{$kata}%");
                    })->orWhereHas('book', function ($b) use ($kata) {
                        $b->where('judul', 'like', "%{$kata}%")
                          ->orWhere('kode_buku', 'like', "%{$kata}%");
                    });
                });
            })
            // filter status (hanya nilai yang valid)
            ->when(in_array($request->status, ['dipinjam', 'dikembalikan']), function ($query) use ($request) {
                $query->where('status', $request->status);
            })
            // filter rentang tanggal pinjam
            ->when($request->filled('dari'), fn ($query) => $query->whereDate('tanggal_pinjam', '>=', $request->dari))
            ->when($request->filled('sampai'), fn ($query) => $query->whereDate('tanggal_pinjam', '<=', $request->sampai))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('loans.index', compact('loans'));
    }

    public function create()
    {
        $members = Member::orderBy('nama')->get();
        $books = Book::where('stok', '>', 0)
            ->orderBy('judul')
            ->get();

        return view('loans.create', compact('members', 'books'));
    }

    public function store(Request $request)
    {
       $validated = $request->validate([
    'member_id' => 'required|integer|exists:members,id',
    'book_id' => 'required|integer|exists:books,id',
    'tanggal_pinjam' => 'required|date|before_or_equal:today',
], [
    'member_id.required' => 'Anggota wajib dipilih.',
    'member_id.exists' => 'Anggota tidak ditemukan.',
    'book_id.required' => 'Buku wajib dipilih.',
    'book_id.exists' => 'Buku tidak ditemukan.',
    'tanggal_pinjam.required' => 'Tanggal peminjaman wajib diisi.',
    'tanggal_pinjam.before_or_equal' => 'Tanggal peminjaman tidak boleh melebihi hari ini.',
]);

        DB::transaction(function () use ($validated) {

            $book = Book::whereKey($validated['book_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($book->stok < 1) {
                throw ValidationException::withMessages([
                    'book_id' => 'Stok buku habis dan tidak dapat dipinjam.',
                ]);
            }

            $book->decrement('stok');

            Loan::create([
                'member_id' => $validated['member_id'],
                'book_id' => $validated['book_id'],
                'tanggal_pinjam' => $validated['tanggal_pinjam'],
                'tanggal_kembali' => null,
                'status' => 'dipinjam',
            ]);
        });

        return redirect()
            ->route('loans.index')
            ->with('success', 'Peminjaman buku berhasil dicatat!');
    }

    public function returnBook(Loan $loan)
    {
        DB::transaction(function () use ($loan) {

            $loan = Loan::whereKey($loan->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($loan->status === 'dikembalikan') {
                throw ValidationException::withMessages([
                    'loan' => 'Buku ini sudah dikembalikan sebelumnya.',
                ]);
            }

            $book = Book::whereKey($loan->book_id)
                ->lockForUpdate()
                ->firstOrFail();

            $book->increment('stok');

            $loan->update([
                'tanggal_kembali' => now()->toDateString(),
                'status' => 'dikembalikan',
            ]);
        });

        return redirect()
            ->route('loans.index')
            ->with('success', 'Buku berhasil dikembalikan!');
    }
}
