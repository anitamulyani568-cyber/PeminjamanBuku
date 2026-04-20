<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Config;


class BorrowingController extends Controller
{
    public function index()
    {
        $borrowings = auth()->user()
            ->borrowings()
            ->where('status', Borrowing::STATUS_BORROWED)
            ->with('book')
            ->latest()
            ->paginate(10);

        return view('user.borrowings.index', compact('borrowings'));
    }

    public function store(Request $request, Book $book)
    {
        $user = auth()->user();
        $maxBorrowDays = config('library.max_borrow_days');
        $maxBorrowsPerUser = config('library.max_borrows_per_user');

        // Check book stock
        if ($book->stock < 1) {
            return back()->with('error', '❌ Stok buku habis. Tunggu sampai ada peminjaman yang dikembalikan.');
        }

        // Check duplicate active borrow for same book
        if (Borrowing::hasActiveBorrowForBook($user->id, $book->id)) {
            return back()->with('error', '❌ Anda sudah punya peminjaman aktif untuk buku ini. Selesaikan dulu sebelum pinjam lagi.');
        }

        // Check if user has overdue borrowings
        $overdueCount = $user->borrowings()
            ->where('status', Borrowing::STATUS_BORROWED)
            ->whereDate('return_date', '<', now()->toDateString())
            ->count();
        
        if ($overdueCount > 0) {
            return back()->with('error', '❌ Anda memiliki ' . $overdueCount . ' peminjaman yang telat. Selesaikan dulu sebelum meminjam buku lagi.');
        }

        $data = $request->validate([
            'borrow_date' => ['required', 'date', 'after_or_equal:today'],
            'return_date' => ['required', 'date', 'after:borrow_date', 'after_or_equal:today'],
        ]);

        $borrowDate = \Carbon\Carbon::parse($data['borrow_date']);
        $returnDate = \Carbon\Carbon::parse($data['return_date']);
        $days = $borrowDate->diffInDays($returnDate);
        
        $maxFutureDate = now()->addDays(30); // Max 30 hari ke depan

        // Validate borrow_date not too far in the future
        if ($borrowDate > $maxFutureDate) {
            return back()->with('error', '❌ Tanggal pinjam tidak boleh lebih dari 30 hari ke depan.');
        }

        // Validate minimum 1 day borrow period
        if ($days < 1) {
            return back()->with('error', '❌ Durasi peminjaman minimal 1 hari.');
        }

        // Validate maximum borrow days
        if ($days > $maxBorrowDays) {
            return back()->with('error', '❌ Durasi peminjaman maksimal ' . $maxBorrowDays . ' hari. Anda memilih ' . $days . ' hari.');
        }

        // Check active borrowings count (ALL books, not specific book)
        $activeCount = Borrowing::getActiveBorrowingsForUser($user->id);

        if ($activeCount >= $maxBorrowsPerUser) {
            return back()->with('error', '❌ Maksimal ' . $maxBorrowsPerUser . ' peminjaman aktif. Anda sudah punya ' . $activeCount . ' peminjaman. Selesaikan yang lama dulu.');
        }

        Borrowing::create([
            'user_id' => $user->id,
            'book_id' => $book->id,
            'borrow_date' => $data['borrow_date'],
            'return_date' => $data['return_date'],
            'status' => Borrowing::STATUS_PENDING,
            'request_type' => Borrowing::REQUEST_TYPE_BORROW,
        ]);

        return back()->with('success', '✅ Permintaan peminjaman berhasil dikirim. Menunggu persetujuan admin.');
    }

    public function requestReturn(Request $request, Borrowing $borrowing)
    {
        abort_unless($borrowing->user_id === auth()->id(), 403);
        $maxBorrowDays = config('library.max_borrow_days');

        if ($borrowing->status !== Borrowing::STATUS_BORROWED) {
            return back()->with('error', '❌ Hanya peminjaman yang sedang aktif yang bisa diajukan untuk pengembalian.');
        }

        $data = $request->validate([
            'return_date' => ['required', 'date', 'after_or_equal:today'],
        ], [
            'return_date.after_or_equal' => 'Tanggal pengembalian tidak boleh di masa lalu.',
        ]);

        $returnDate = \Carbon\Carbon::parse($data['return_date']);

        // Validate return_date is after borrow_date
        if ($returnDate <= $borrowing->borrow_date) {
            return back()->with('error', '❌ Tanggal pengembalian harus setelah tanggal pinjam (' . $borrowing->borrow_date->format('d M Y') . ').');
        }

        // Validate return_date is not before today (can't change past return)
        if ($returnDate < now()->toDateString()) {
            return back()->with('error', '❌ Tidak bisa mengubah tanggal pengembalian ke tanggal yang sudah lewat.');
        }

        // Check return date doesn't exceed max borrow days
        $days = $borrowing->borrow_date->diffInDays($returnDate);
        if ($days > $maxBorrowDays) {
            return back()->with('error', '❌ Durasi peminjaman maksimal ' . $maxBorrowDays . ' hari. Total: ' . $days . ' hari.');
        }

        // Validate minimum 1 day
        if ($days < 1) {
            return back()->with('error', '❌ Durasi peminjaman minimal 1 hari.');
        }

        $borrowing->update([
            'status' => Borrowing::STATUS_PENDING,
            'return_date' => $data['return_date'],
            'request_type' => Borrowing::REQUEST_TYPE_RETURN,
        ]);

        return back()->with('success', '✅ Permintaan pengembalian berhasil dikirim. Menunggu persetujuan admin.');
    }
}
