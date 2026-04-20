@extends('layouts.admin')

@section('page-title', 'Detail Peminjaman')

@section('admin-content')
@php
    $isBorrowRequest = $borrowing->status === 'pending' && $borrowing->isBorrowRequest();
    $isReturnRequest = $borrowing->status === 'pending' && $borrowing->isReturnRequest();

    if ($isBorrowRequest) {
        $statusLabel = 'Menunggu Persetujuan';
        $statusClass = 'text-bg-secondary';
        $statusDescription = 'Permintaan pinjam baru menunggu persetujuan admin.';
    } elseif ($isReturnRequest) {
        $statusLabel = 'Menunggu Pengembalian';
        $statusClass = 'text-bg-warning';
        $statusDescription = 'User sudah mengajukan pengembalian dan siap diproses.';
    } elseif ($borrowing->status === 'borrowed') {
        $statusLabel = 'Sedang Dipinjam';
        $statusClass = 'text-bg-primary';
        $statusDescription = 'Buku masih berada di tangan user.';
    } else {
        $statusLabel = 'Dikembalikan';
        $statusClass = 'text-bg-success';
        $statusDescription = 'Peminjaman sudah selesai dan buku sudah kembali.';
    }

    $userName = \Illuminate\Support\Str::limit($borrowing->user->name, 24);
    $userEmail = \Illuminate\Support\Str::limit($borrowing->user->email, 30);
    $bookTitle = \Illuminate\Support\Str::limit($borrowing->book->title, 28);
    $bookAuthor = \Illuminate\Support\Str::limit($borrowing->book->author, 30);
    $publisher = $borrowing->book->publisher ? \Illuminate\Support\Str::limit($borrowing->book->publisher, 30) : null;
@endphp

<div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
    <div>
        <span class="soft-badge bg-white text-dark mb-3">Detail Peminjaman</span>
        <h4 class="mb-1">Peminjaman #{{ $borrowing->id }}</h4>
        <p class="text-muted mb-0">Ringkasan user, buku, status, dan aksi dalam satu halaman.</p>
    </div>

    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('admin.borrowings.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </div>
</div>

<div class="row g-4 align-items-start">
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-body p-4">
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="p-3 rounded-4 bg-light border h-100">
                            <div class="text-muted small text-uppercase mb-1">User</div>
                            <h5 class="mb-1 text-clamp-2" title="{{ $borrowing->user->name }}">{{ $userName }}</h5>
                            <div class="text-muted small text-clamp-2" title="{{ $borrowing->user->email }}">{{ $userEmail }}</div>
                            <div class="mt-3 d-flex flex-wrap gap-2">
                                <span class="soft-badge bg-white text-dark">ID {{ $borrowing->user->id }}</span>
                                <span class="soft-badge bg-white text-dark text-truncate" title="{{ $borrowing->user->phone ?? '' }}">
                                    {{ $borrowing->user->phone ?? 'No. HP belum diisi' }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="p-3 rounded-4 bg-light border h-100">
                            <div class="text-muted small text-uppercase mb-1">Buku</div>
                            <h5 class="mb-1 text-clamp-2" title="{{ $borrowing->book->title }}">{{ $bookTitle }}</h5>
                            <div class="text-muted small text-clamp-2">
                                <span title="{{ $borrowing->book->author }}">{{ $bookAuthor }}</span>
                                @if ($publisher)
                                    <span title="{{ $borrowing->book->publisher }}">- {{ $publisher }}</span>
                                @endif
                            </div>
                            <div class="mt-3 d-flex flex-wrap gap-2">
                                <span class="soft-badge bg-white text-dark">Tahun {{ $borrowing->book->year ?? '-' }}</span>
                                <span class="soft-badge bg-white text-dark">Stok {{ $borrowing->book->stock }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="p-3 rounded-4 border h-100">
                            <div class="text-muted small text-uppercase mb-2">Status</div>
                            <span class="badge {{ $statusClass }} fs-6 mb-2">{{ $statusLabel }}</span>
                            <p class="text-muted small mb-0 text-clamp-2">{{ $statusDescription }}</p>
                            @if ($borrowing->fine_amount > 0)
                                <div class="mt-3">
                                    <span class="badge bg-danger">Denda Rp {{ number_format($borrowing->fine_amount) }}</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="row g-3 mt-1">
                    <div class="col-md-6">
                        <div class="p-3 rounded-4 border h-100">
                            <div class="text-muted small text-uppercase mb-2">Tanggal Pinjam</div>
                            <div class="fw-semibold">{{ $borrowing->borrow_date?->format('d M Y') ?? '-' }}</div>
                            <p class="text-muted small mb-0 mt-2">Tanggal mulai peminjaman yang tercatat pada sistem.</p>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="p-3 rounded-4 border h-100">
                            <div class="text-muted small text-uppercase mb-2">Tanggal Kembali</div>
                            <div class="fw-semibold">{{ $borrowing->return_date?->format('d M Y') ?? '-' }}</div>
                            <p class="text-muted small mb-0 mt-2">
                                {{ $borrowing->status === 'returned' ? 'Buku sudah dikembalikan.' : 'Jadwal pengembalian yang tercatat.' }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="mt-3 p-3 rounded-4 bg-light border">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <div>
                            <div class="text-muted small text-uppercase mb-1">Riwayat Pengembalian</div>
                            <div class="fw-semibold text-clamp-2">
                                {{ $borrowing->status === 'returned' ? $borrowing->return_date?->format('d M Y') : 'Belum dikembalikan' }}
                            </div>
                        </div>
                        <span class="badge text-bg-light border">
                            {{ $borrowing->status === 'returned' ? 'Selesai' : 'Aktif' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card sticky-lg-top" style="top: 1.5rem;">
            <div class="card-body p-4">
                <div class="mb-3">
                    <h6 class="card-title mb-1">Aksi Cepat</h6>
                    <p class="text-muted small mb-0">
                        Tombol akan muncul sesuai status peminjaman agar panel tetap rapi.
                    </p>
                </div>

                <div class="d-grid gap-2">
                    @if ($isBorrowRequest)
                        <form method="POST" action="{{ route('admin.borrowings.update-status', $borrowing) }}">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="action" value="borrowed">
                            <button class="btn btn-success w-100">Setujui Peminjaman</button>
                        </form>
                    @endif

                    @if ($borrowing->status === 'borrowed' || $isReturnRequest)
                        <form method="POST" action="{{ route('admin.borrowings.update-status', $borrowing) }}">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="action" value="returned">
                            <button class="btn btn-primary w-100">Proses Pengembalian</button>
                        </form>
                    @endif

                    <a href="{{ route('admin.borrowings.index') }}" class="btn btn-outline-primary">
                        Lihat Semua Peminjaman
                    </a>
                </div>

                <hr class="my-4">

                <form method="POST" action="{{ route('admin.borrowings.destroy', $borrowing) }}" onsubmit="return confirm('Yakin hapus data peminjaman ini?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-outline-danger w-100">Hapus Data</button>
                </form>

                <div class="mt-3">
                    <small class="text-muted d-block">
                        Status saat ini: <span class="fw-semibold">{{ $statusLabel }}</span>
                    </small>
                    <small class="text-muted d-block mt-1">
                        {{ $statusDescription }}
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
