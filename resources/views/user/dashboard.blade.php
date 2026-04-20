@extends('layouts.app')

@section('title', 'Dashboard User')

@section('content')
<div class="page-hero p-4 p-md-5 mb-4">
    <div class="row align-items-center g-4">
        <div class="col-lg-8">
            <span class="soft-badge bg-white text-dark mb-3">Dashboard User</span>
            <h1 class="display-6 fw-bold mb-2">Halo, {{ auth()->user()->name }}</h1>
            <p class="lead text-white-50 mb-0">Silakan jelajahi katalog buku, pinjam buku, dan cek riwayat peminjamanmu di sini.</p>
        </div>
        <div class="col-lg-4">
            <div class="card bg-white text-dark">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between"><span>Total Buku</span><strong>{{ $bookCount }}</strong></div>
                    <div class="d-flex justify-content-between"><span>Peminjaman Aktif</span><strong>{{ $activeBorrowings }}</strong></div>
                    <div class="d-flex justify-content-between"><span>Riwayat</span><strong>{{ $historyCount }}</strong></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <strong>Buku Terbaru</strong>
                <a href="{{ route('user.books.index') }}" class="btn btn-sm btn-outline-primary">Lihat semua</a>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    @forelse ($recentBooks as $book)
                        <div class="col-md-6">
                            <a href="{{ route('user.books.show', $book) }}" class="border rounded-4 p-3 h-100 d-block text-decoration-none text-reset">
                                <div class="fw-semibold">{{ $book->title }}</div>
                                <div class="text-muted small">{{ $book->author }}</div>
                                <div class="small mt-2">Stok: {{ $book->stock }}</div>
                            </a>
                        </div>
                    @empty
                        <div class="col-12 text-muted">Belum ada buku.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header bg-white"><strong>Riwayat Terbaru</strong></div>
            <div class="card-body">
                @forelse ($recentBorrowings as $borrowing)
<div class="d-flex justify-content-between align-items-start border-bottom py-3 gap-3">
                        <div>
                            <div class="fw-semibold">{{ $borrowing->book->title }}</div>
                            <div class="text-muted small">{{ $borrowing->borrow_date?->format('d M Y') }}</div>
                        </div>
<div class="d-flex gap-2 align-items-center flex-shrink-0 flex-wrap">
    @if ($borrowing->status === 'returned')
        <span class="badge {{ $borrowing->fine > 0 ? 'bg-danger' : 'text-bg-success' }}">✅ Sudah Dikembalikan{{ $borrowing->fine > 0 ? ' (Denda)' : '' }}</span>
    @elseif ($borrowing->status === 'borrowed')
        <span class="badge text-bg-primary">📖 Sedang Dipinjam</span>
    @elseif ($borrowing->status === 'pending')
        <span class="badge text-bg-secondary">⏳ Menunggu Persetujuan</span>
    @else
        <span class="badge text-bg-warning">🔄 Menunggu Pengembalian</span>
    @endif
    @if ($borrowing->fine > 0)
        <span class="badge bg-danger ms-1">Rp {{ number_format($borrowing->fine) }}</span>
    @endif
    @if($borrowing->status === 'borrowed')
        <form method="POST" action="{{ route('user.borrowings.request-return', $borrowing) }}" class="d-inline">
            @csrf
            <input type="date" name="return_date" class="form-control form-control-sm d-none" value="{{ now()->format('Y-m-d') }}" min="{{ now()->format('Y-m-d') }}" required>
            <button type="submit" class="btn btn-sm btn-warning">Ajukan Pengembalian</button>
        </form>
    @endif
</div>
                    </div>
                @empty
                    <div class="text-muted">Belum ada riwayat peminjaman.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
