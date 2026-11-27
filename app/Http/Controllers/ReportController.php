<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function index()
    {
        $loans = Loan::with(['member', 'book'])
            ->latest()
            ->get();

        $totalLoans = $loans->count();

        $activeLoans = $loans->where('status', 'dipinjam')->count();

        $returnedLoans = $loans->where('status', 'dikembalikan')->count();

        return view('reports.index', compact(
            'loans',
            'totalLoans',
            'activeLoans',
            'returnedLoans'
        ));
    }

    public function download()
    {
        $loans = Loan::with(['member', 'book'])
            ->latest()
            ->get();

        $pdf = Pdf::loadView('reports.pdf', compact('loans'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('laporan-peminjaman-perpustakaan.pdf');
    }
}
