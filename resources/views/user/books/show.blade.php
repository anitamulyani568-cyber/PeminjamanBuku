@extends('layouts.app')

@section('title', $book->title)

@section('content')
@php
    $publisher = $book->publisher ? \Illuminate\Support\Str::limit($book->publisher, 28) : '-';
    $author = \Illuminate\Support\Str::limit($book->author, 32);
    $description = $book->description
        ? \Illuminate\Support\Str::limit(strip_tags($book->description), 260)
        : 'Tidak ada deskripsi.';
    $statusLabel = 'Tersedia';
    $statusClass = 'text-bg-success';
    $statusMessage = 'Buku siap dipinjam.';

    if ($activeBorrowing) {
        if ($activeBorrowing->status === 'pending') {
            $statusLabel = 'Menunggu Persetujuan';
            $statusClass = 'text-bg-warning';
            $statusMessage = 'Pengajuan peminjaman sudah dikirim dan sedang menunggu konfirmasi admin.';
        } else {
            $statusLabel = 'Sedang Dipinjam';
            $statusClass = 'text-bg-primary';
            $statusMessage = 'Kamu sudah memiliki peminjaman aktif untuk buku ini.';
        }
    }
@endphp

<div class="d-flex justify-content-between align-items-center mb-4 gap-2 flex-wrap">
    <div class="btn-group" role="group">
        <a href="{{ route('user.books.index') }}" class="btn btn-outline-secondary">Kembali ke Buku</a>
        <a href="{{ route('user.dashboard') }}" class="btn btn-outline-primary">Kembali ke Dashboard</a>
    </div>
    <span class="text-muted">Detail Buku</span>
</div>

<div class="card">
    <div class="card-body p-4">
        <div class="row g-4">
            <div class="col-lg-5">
                @if ($book->getImageUrl())
                    <img src="{{ $book->getImageUrl() }}" class="img-fluid rounded-4 shadow-sm w-100" alt="{{ $book->title }}" style="max-height: 420px; object-fit: cover;">
                @else
                    <div class="bg-light rounded-4 shadow-sm d-flex align-items-center justify-content-center w-100" style="height: 320px;">
                        <div class="text-center">
                            <i class="bi bi-book" style="font-size: 4rem; color: #ccc;"></i>
                            <p class="text-muted mt-2 mb-0">Tidak ada gambar sampul</p>
                        </div>
                    </div>
                @endif
            </div>

            <div class="col-lg-7">
                <div class="d-flex flex-wrap gap-2 align-items-center mb-2">
                    <span class="soft-badge bg-white text-dark">Peminjaman Buku</span>
                    <span class="badge {{ $statusClass }}">{{ $statusLabel }}</span>
                </div>

                <h1 class="h3 mb-2 text-clamp-2">{{ $book->title }}</h1>
                <p class="text-muted mb-3 text-clamp-2">{{ $author }} - {{ $publisher }}</p>

                <div class="row g-3 mb-4">
                    <div class="col-sm-4">
                        <div class="p-3 border rounded-4 h-100">
                            <div class="text-muted small text-uppercase">Tahun</div>
                            <div class="fw-semibold">{{ $book->year ?? '-' }}</div>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="p-3 border rounded-4 h-100">
                            <div class="text-muted small text-uppercase">Stok</div>
                            <div class="fw-semibold">{{ $book->stock }}</div>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="p-3 border rounded-4 h-100">
                            <div class="text-muted small text-uppercase">Status Buku</div>
                            <div class="fw-semibold">{{ $book->stock > 0 ? 'Siap Dipinjam' : 'Stok Habis' }}</div>
                        </div>
                    </div>
                </div>

                <div class="p-3 border rounded-4 mb-4 bg-light">
                    <div class="text-muted small text-uppercase mb-1">Deskripsi</div>
                    <p class="mb-0 lh-lg text-clamp-3" title="{{ $book->description }}">
                        {{ $description }}
                    </p>
                </div>

                @if ($activeBorrowing)
                    <div class="p-3 rounded-4 border {{ $activeBorrowing->status === 'pending' ? 'border-warning bg-warning-subtle' : 'border-primary bg-primary-subtle' }}">
                        <div class="d-flex justify-content-between align-items-start gap-3 flex-wrap">
                            <div class="min-w-0">
                                <div class="text-muted small text-uppercase mb-1">Status Aktif</div>
                                <h5 class="mb-1 text-clamp-2">{{ $statusLabel }}</h5>
                                <p class="mb-0 text-clamp-2">{{ $statusMessage }}</p>
                            </div>
                            <span class="badge {{ $statusClass }} text-nowrap">{{ $activeBorrowing->borrow_date?->format('d M Y') ?? 'Tanggal belum ada' }}</span>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <div class="row g-4 mt-2">
            <div class="col-lg-7">
                @if (! $activeBorrowing)
                    <div class="card border-0 shadow-none bg-light">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                                <div>
                                    <h5 class="mb-1">Ajukan Peminjaman</h5>
                                    <p class="text-muted mb-0">Isi tanggal pinjam dan kembali sesuai durasi yang diizinkan.</p>
                                </div>
                                <span class="badge text-bg-light border">Maks. {{ config('library.max_borrow_days') }} hari</span>
                            </div>

                            <form method="POST" action="{{ route('user.borrowings.store', $book) }}" id="borrowForm">
                                @csrf
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Tanggal Pinjam</label>
                                        <input
                                            type="date"
                                            name="borrow_date"
                                            id="borrowDate"
                                            class="form-control @error('borrow_date') is-invalid @enderror"
                                            value="{{ old('borrow_date', now()->format('Y-m-d')) }}"
                                            min="{{ now()->format('Y-m-d') }}"
                                            max="{{ now()->addDays(30)->format('Y-m-d') }}"
                                            required
                                        >
                                        @error('borrow_date')
                                            <div class="text-danger small mt-1">{{ $message }}</div>
                                        @enderror
                                        <div class="form-text">Pilih hari ini atau maksimal 30 hari ke depan.</div>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Tanggal Kembali</label>
                                        <input
                                            type="date"
                                            name="return_date"
                                            id="returnDate"
                                            class="form-control @error('return_date') is-invalid @enderror"
                                            value="{{ old('return_date', now()->addDays(7)->format('Y-m-d')) }}"
                                            min="{{ now()->format('Y-m-d') }}"
                                            max="{{ now()->addDays(config('library.max_borrow_days'))->format('Y-m-d') }}"
                                            required
                                        >
                                        @error('return_date')
                                            <div class="text-danger small mt-1">{{ $message }}</div>
                                        @enderror
                                        <div class="form-text">Durasi pinjam: <strong id="borrowDays">7</strong> hari</div>
                                    </div>
                                </div>

                                <button class="btn btn-primary w-100 mt-3" @disabled($book->stock < 1)>
                                    Pinjam Buku
                                </button>

                                <div class="alert alert-info small mt-3 mb-0">
                                    <strong>Catatan:</strong>
                                    <ul class="mb-0 ps-3 mt-2">
                                        <li>Maksimal {{ config('library.max_borrow_days') }} hari pinjam</li>
                                        <li>Maksimal {{ config('library.max_borrows_per_user') }} peminjaman aktif</li>
                                        <li>Denda Rp {{ number_format(config('library.fine_rate')) }}/hari jika telat</li>
                                        <li>Tidak bisa pinjam jika masih ada pengajuan aktif</li>
                                    </ul>
                                </div>
                            </form>
                        </div>
                    </div>
                @else
                    <div class="alert alert-warning mb-0">
                        <strong>Informasi:</strong> {{ $statusMessage }}
                    </div>
                @endif
            </div>

            <div class="col-lg-5">
                <div class="card border-0 shadow-none bg-light h-100">
                    <div class="card-body p-4">
                        <h5 class="mb-3">Info Singkat</h5>
                        <div class="d-grid gap-2">
                            <div class="d-flex justify-content-between gap-3">
                                <span class="text-muted">Status</span>
                                <strong class="text-end">{{ $statusLabel }}</strong>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="text-muted">Stok</span>
                                <strong class="text-end">{{ $book->stock > 0 ? $book->stock . ' tersedia' : 'Stok habis' }}</strong>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="text-muted">Maks. Pinjam</span>
                                <strong class="text-end">{{ config('library.max_borrow_days') }} hari</strong>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="text-muted">Kondisi</span>
                                <strong class="text-end">{{ $book->stock > 0 ? 'Siap dipinjam' : 'Belum tersedia' }}</strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const borrowDateInput = document.getElementById('borrowDate');
    const returnDateInput = document.getElementById('returnDate');
    const borrowDaysDisplay = document.getElementById('borrowDays');
    const maxBorrowDays = {{ config('library.max_borrow_days') }};

    function updateBorrowInfo() {
        if (!borrowDateInput || !returnDateInput || !borrowDateInput.value || !returnDateInput.value) return;

        const borrowDate = new Date(borrowDateInput.value);
        const returnDate = new Date(returnDateInput.value);
        const days = Math.floor((returnDate - borrowDate) / (1000 * 60 * 60 * 24));

        if (borrowDaysDisplay) {
            borrowDaysDisplay.textContent = days > 0 ? days : 0;
        }

        if (days > maxBorrowDays) {
            returnDateInput.classList.add('is-invalid');
        } else {
            returnDateInput.classList.remove('is-invalid');
        }
    }

    function updateReturnDateMax() {
        if (!borrowDateInput || !borrowDateInput.value || !returnDateInput) return;

        const borrowDate = new Date(borrowDateInput.value);
        const maxReturnDate = new Date(borrowDate);
        maxReturnDate.setDate(maxReturnDate.getDate() + maxBorrowDays);

        returnDateInput.max = maxReturnDate.toISOString().split('T')[0];
        returnDateInput.min = borrowDateInput.value;
    }

    borrowDateInput?.addEventListener('change', updateReturnDateMax);
    borrowDateInput?.addEventListener('change', updateBorrowInfo);
    returnDateInput?.addEventListener('change', updateBorrowInfo);

    updateReturnDateMax();
    updateBorrowInfo();
});
</script>
@endpush
