@extends('layouts.admin')

@section('page-title', 'Dashboard Admin')

@section('admin-content')
<div class="row g-3">
    <div class="col-md-3">
        <a href="{{ route('admin.books.index') }}" class="card h-100 text-decoration-none text-reset">
            <div class="card-body"><div class="text-muted">Jumlah Buku</div><div class="display-6 fw-bold">{{ $bookCount }}</div></div>
        </a>
    </div>
    <div class="col-md-3">
        <a href="{{ route('admin.users.index') }}" class="card h-100 text-decoration-none text-reset">
            <div class="card-body"><div class="text-muted">Jumlah User</div><div class="display-6 fw-bold">{{ $userCount }}</div></div>
        </a>
    </div>
    <div class="col-md-3">
        <a href="{{ route('admin.borrowings.index') }}" class="card h-100 text-decoration-none text-reset">
            <div class="card-body"><div class="text-muted">Peminjaman</div><div class="display-6 fw-bold">{{ $borrowingCount }}</div></div>
        </a>
    </div>
    <div class="col-md-3">
        <a href="{{ route('admin.borrowings.index', ['status' => 'pending']) }}" class="card h-100 text-decoration-none text-reset">
            <div class="card-body"><div class="text-muted">Menunggu Persetujuan</div><div class="display-6 fw-bold">{{ $pendingApprovalCount }}</div></div>
        </a>
    </div>
</div>

<div class="row g-3 mt-1">
    <div class="col-md-4">
        <a href="{{ route('admin.borrowings.index', ['status' => 'borrowed']) }}" class="card h-100 text-decoration-none text-reset">
            <div class="card-body"><div class="text-muted">Dipinjam</div><div class="h2 mb-0">{{ $borrowedCount }}</div></div>
        </a>
    </div>
    <div class="col-md-4">
        <a href="{{ route('admin.borrowings.index', ['status' => 'returned']) }}" class="card h-100 text-decoration-none text-reset">
            <div class="card-body"><div class="text-muted">Dikembalikan</div><div class="h2 mb-0">{{ $returnedCount }}</div></div>
        </a>
    </div>
    <div class="col-md-4">
        <div class="card h-100"><div class="card-body"><div class="text-muted">Admin Login</div><div class="h2 mb-0">{{ auth()->user()->name }}</div></div></div>
    </div>
</div>

<div class="row g-3 mt-4">
    <div class="col-12">
        <div class="card">
<div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Peminjaman Terbaru</h5>
                <a href="{{ route('admin.borrowings.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 20%;">User</th>
                                <th style="width: 40%;">Buku</th>
                                <th style="width: 15%;">Status</th>
                                <th style="width: 25%;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentBorrowings as $borrowing)
                                <tr>
                                    <td class="fw-semibold small">{{ Str::limit($borrowing->user->name, 12) }}</td>
                                    <td class="small">{{ Str::limit($borrowing->book->title, 25) }}</td>
                                    <td class="small">
                                        @if ($borrowing->status === 'pending' && $borrowing->borrow_date >= now()->startOfDay() && $borrowing->return_date > $borrowing->borrow_date)
                                            <span class="badge text-bg-secondary">Pending</span>
                                        @elseif ($borrowing->status === 'borrowed')
                                            <span class="badge text-bg-primary">Dipinjam</span>
                                        @elseif ($borrowing->status === 'returned')
                                            <span class="badge text-bg-success">Kembali</span>
                                        @else
                                            <span class="badge text-bg-warning">Menunggu Pengembalian</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($borrowing->status === 'pending' && $borrowing->borrow_date >= now()->startOfDay() && $borrowing->return_date > $borrowing->borrow_date)
                                            <form method="POST" action="{{ route('admin.borrowings.update-status', $borrowing) }}" class="d-inline me-1">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="action" value="borrowed">
                                                <button class="btn btn-success btn-sm px-2 py-0">Setuju</button>
                                            </form>
                                        @endif
                                        @if ($borrowing->status === 'borrowed' || ($borrowing->status === 'pending' && $borrowing->return_date))
                                            <form method="POST" action="{{ route('admin.borrowings.update-status', $borrowing) }}" class="d-inline me-1">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="action" value="returned">
                                                <button class="btn btn-primary btn-sm px-2 py-0">Kembali</button>
                                            </form>
                                        @endif
                                        @if ($borrowing->status === 'returned')
                                            <form method="POST" action="{{ route('admin.borrowings.destroy', $borrowing) }}" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-danger btn-sm px-2 py-0" onclick="return confirm('Hapus?')">Hapus</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted small py-3">Tidak ada aktivitas terbaru</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
