<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\Member;
use App\Models\Loan;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBooks = Book::count();

        $totalMembers = Member::count();

        $totalLoans = Loan::count();

        $activeLoans = Loan::where('status', 'dipinjam')->count();

        $availableStock = Book::sum('stok');

        $totalCategories = Category::count();

        return view('dashboard', compact(
            'totalBooks',
            'totalMembers',
            'totalLoans',
            'activeLoans',
            'availableStock',
            'totalCategories'
        ));
    }
}
