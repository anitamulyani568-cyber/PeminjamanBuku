<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Borrowing;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'bookCount' => Book::count(),
            'userCount' => User::where('role', User::ROLE_USER)->count(),
            'borrowingCount' => Borrowing::count(),
            'pendingApprovalCount' => Borrowing::where('status', Borrowing::STATUS_PENDING)
                ->where(function ($query) {
                    $query->where('request_type', Borrowing::REQUEST_TYPE_BORROW)
                        ->orWhere(function ($fallbackQuery) {
                            $fallbackQuery->whereNull('request_type')
                                ->where('borrow_date', '>=', now()->startOfDay());
                        });
                })
                ->count(),
            'borrowedCount' => Borrowing::where('status', Borrowing::STATUS_BORROWED)->count(),
            'returnedCount' => Borrowing::where('status', Borrowing::STATUS_RETURNED)->count(),
'recentBorrowings' => Borrowing::with(['user', 'book'])->latest()->limit(6)->get(),
        ]);
    }
}
