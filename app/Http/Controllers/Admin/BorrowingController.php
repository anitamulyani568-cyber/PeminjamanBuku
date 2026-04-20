<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Borrowing;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BorrowingController extends Controller
{
    public function index(Request $request)
    {
        $borrowings = Borrowing::with(['user', 'book'])
            ->when($request->string('search')->toString(), function ($query, $search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->whereHas('user', fn ($userQuery) => $userQuery->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('book', fn ($bookQuery) => $bookQuery->where('title', 'like', "%{$search}%"));
                });
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $status = $request->string('status')->toString();

                if ($status === 'pending') {
                    $query->where('status', Borrowing::STATUS_PENDING)
                        ->where(function ($pendingQuery) {
                            $pendingQuery->where('request_type', Borrowing::REQUEST_TYPE_BORROW)
                                ->orWhere(function ($fallbackQuery) {
                                    $fallbackQuery->whereNull('request_type')
                                        ->where('borrow_date', '>=', now()->startOfDay());
                                });
                        });
                } elseif ($status === 'pending_return') {
                    $query->where('status', Borrowing::STATUS_PENDING)
                        ->where(function ($pendingQuery) {
                            $pendingQuery->where('request_type', Borrowing::REQUEST_TYPE_RETURN)
                                ->orWhere(function ($fallbackQuery) {
                                    $fallbackQuery->whereNull('request_type')
                                        ->where('borrow_date', '<', now()->startOfDay());
                                });
                        });
                } else {
                    $query->where('status', $status);
                }
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.borrowings.index', compact('borrowings'));
    }

    public function updateStatus(Request $request, Borrowing $borrowing)
    {
        $data = $request->validate([
            'action' => ['required', Rule::in([Borrowing::STATUS_BORROWED, Borrowing::STATUS_RETURNED])],
        ]);

        if ($data['action'] === Borrowing::STATUS_BORROWED) {
            // Validate borrow request
            if ($borrowing->status !== Borrowing::STATUS_PENDING) {
                return back()->with('error', 'Hanya permintaan pinjam yang bisa disetujui.');
            }

            if (!$borrowing->isBorrowRequest()) {
                return back()->with('error', 'Ini adalah permintaan pengembalian, bukan permintaan pinjam.');
            }

            // Check borrow_date is today or future (valid)
            if ($borrowing->borrow_date < now()->startOfDay()) {
                return back()->with('error', 'Tanggal pinjam sudah berlalu. Permintaan tidak valid.');
            }

            // Check return_date is after borrow_date
            if ($borrowing->return_date <= $borrowing->borrow_date) {
                return back()->with('error', 'Tanggal pengembalian harus setelah tanggal pinjam. Data tidak valid.');
            }

            // Check book stock available
            if ($borrowing->book->stock < 1) {
                return back()->with('error', 'Stok buku habis. Tidak bisa disetujui.');
            }

            // Check user max active borrowings (including this approval)
            $maxBorrowsPerUser = config('library.max_borrows_per_user');
            $currentActive = Borrowing::where('user_id', $borrowing->user_id)
                ->whereIn('status', [Borrowing::STATUS_PENDING, Borrowing::STATUS_BORROWED])
                ->count();
            if ($currentActive > $maxBorrowsPerUser) {
                return back()->with('error', 'User ' . $borrowing->user->name . ' sudah mencapai batas maksimal ' . $maxBorrowsPerUser . ' peminjaman aktif. Tolak atau hapus peminjaman lain dulu.');
            }

            // Approve and decrease stock
            $borrowing->book->decrement('stock');
            $borrowing->update(['status' => Borrowing::STATUS_BORROWED]);

            return back()->with('success', 'Permintaan peminjaman disetujui. Buku berhasil dipinjam oleh ' . $borrowing->user->name . '.');
        }

        if ($data['action'] === Borrowing::STATUS_RETURNED) {
            // Validate can be returned
            if ($borrowing->status === Borrowing::STATUS_RETURNED) {
                return back()->with('error', 'Peminjaman sudah dikembalikan sebelumnya.');
            }

            if ($borrowing->status === Borrowing::STATUS_PENDING && $borrowing->isBorrowRequest()) {
                return back()->with('error', 'Permintaan pinjam belum disetujui. Tidak bisa dikembalikan.');
            }

            // Only BORROWED or RETURN_REQUEST pending can be returned
            if ($borrowing->status !== Borrowing::STATUS_BORROWED && !$borrowing->isReturnRequest()) {
                return back()->with('error', 'Status peminjaman tidak valid untuk pengembalian.');
            }

            // Return book (increase stock)
            if ($borrowing->status === Borrowing::STATUS_BORROWED || $borrowing->isReturnRequest()) {
                $borrowing->book->increment('stock');
            }

            // Calculate fine (based on planned return_date vs actual return date)
            $plannedReturnDate = $borrowing->return_date;
            $actualReturnDate = now()->toDateString();
            
            // diffInDays(other, absolute=false) returns negative if actual is before planned
            $lateDays = \Carbon\Carbon::parse($plannedReturnDate)->diffInDays($actualReturnDate, false);
            $fineAmount = $lateDays > 0 ? $lateDays * config('library.fine_rate') : 0;

            $borrowing->update([
                'status' => Borrowing::STATUS_RETURNED,
                'return_date' => $actualReturnDate,
                'fine_amount' => $fineAmount,
            ]);

            $message = 'Peminjaman berhasil dikembalikan oleh ' . $borrowing->user->name . '.';
            if ($fineAmount > 0) {
                $message .= ' Denda: Rp ' . number_format($fineAmount) . ' (' . $lateDays . ' hari telat).';
            }

            return back()->with('success', $message);
        }

        return back()->with('error', 'Action tidak valid.');
    }

    public function show(Borrowing $borrowing)
    {
        $borrowing->load(['user', 'book']);
        
        return view('admin.borrowings.show', compact('borrowing'));
    }

    public function destroy(Borrowing $borrowing)
    {
        // Jika status borrowed, kembalikan stok
        if ($borrowing->status === Borrowing::STATUS_BORROWED) {
            $borrowing->book->increment('stock');
        }

        $borrowing->delete();

        return back()->with('success', 'Data peminjaman berhasil dihapus.');
    }
}
