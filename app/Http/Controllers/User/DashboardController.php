<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Borrowing;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        return view('user.dashboard', [
            'bookCount' => Book::count(),
            'activeBorrowings' => Borrowing::where('user_id', $user->id)
                ->whereIn('status', [Borrowing::STATUS_PENDING, Borrowing::STATUS_BORROWED])
                ->count(),
            'historyCount' => Borrowing::where('user_id', $user->id)->count(),
            'recentBooks' => Book::latest()->limit(6)->get(),
            'recentBorrowings' => Borrowing::with('book')
                ->where('user_id', $user->id)
                ->latest()
                ->limit(5)
                ->get(),
        ]);
    }
}
