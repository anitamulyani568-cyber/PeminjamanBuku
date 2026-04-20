@extends('layouts.admin')

@php
    $displayName = \Illuminate\Support\Str::limit($user->name, 24);
    $displayEmail = \Illuminate\Support\Str::limit($user->email, 28);
    $displayPhone = $user->phone ? \Illuminate\Support\Str::limit($user->phone, 18) : '-';
    $maxBorrows = config('library.max_borrows_per_user', 3);
    $activeCount = $user->borrowings()->whereIn('status', ['pending', 'borrowed'])->count();
@endphp

@section('page-title', 'Detail Anggota')

@section('admin-content')
<div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
    <div>
        <span class="soft-badge bg-white text-dark mb-3">Detail Anggota</span>
        <h4 class="mb-1">{{ $displayName }}</h4>
        <small class="text-muted">ID {{ $user->id }} | Dibuat {{ $user->created_at?->format('d M Y H:i') ?? '-' }}</small>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-warning">Edit</a>
        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-header bg-white">
                <h6 class="mb-0">Informasi Akun</h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-3">
                    <div>
                        <div class="text-muted small text-uppercase">Email</div>
                        <div class="fw-semibold text-clamp-2" title="{{ $user->email }}">{{ $displayEmail }}</div>
                    </div>
                    <div>
                        <div class="text-muted small text-uppercase">Role</div>
                        <span class="badge text-bg-dark text-uppercase">{{ $user->role }}</span>
                    </div>
                    <div>
                        <div class="text-muted small text-uppercase">Telepon</div>
                        <div class="fw-semibold text-clamp-2" title="{{ $user->phone ?? '-' }}">{{ $displayPhone }}</div>
                    </div>
                    <div>
                        <div class="text-muted small text-uppercase">Total Peminjaman</div>
                        <div class="h5 mb-0">{{ $user->total_borrowings }}</div>
                    </div>
                    <div>
                        <div class="text-muted small text-uppercase">Peminjaman Aktif</div>
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <span class="h5 mb-0">{{ $activeCount }} / {{ $maxBorrows }}</span>
                            @if($activeCount >= $maxBorrows)
                                <span class="badge bg-danger">Melebihi batas</span>
                            @else
                                <span class="badge bg-success">OK</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h6 class="mb-0">Peminjaman Terakhir</h6>
                <span class="badge text-bg-light border">{{ $user->borrowings->count() }} data</span>
            </div>
            <div class="card-body">
                @if($user->borrowings->count())
                    <div class="d-grid gap-3">
                        @foreach($user->borrowings as $borrowing)
                            @php
                                if ($borrowing->status === 'borrowed') {
                                    $statusLabel = 'Dipinjam';
                                    $statusClass = 'text-bg-primary';
                                } elseif ($borrowing->status === 'returned') {
                                    $statusLabel = 'Dikembalikan';
                                    $statusClass = 'text-bg-success';
                                } elseif ($borrowing->isReturnRequest()) {
                                    $statusLabel = 'Menunggu Pengembalian';
                                    $statusClass = 'text-bg-warning';
                                } else {
                                    $statusLabel = 'Menunggu Persetujuan';
                                    $statusClass = 'text-bg-secondary';
                                }
                            @endphp

                            <div class="border rounded-4 p-3">
                                <div class="d-flex justify-content-between align-items-start gap-3">
                                    <div class="min-w-0 flex-grow-1">
                                        <div class="fw-semibold text-truncate" title="{{ $borrowing->book->title }}">
                                            {{ \Illuminate\Support\Str::limit($borrowing->book->title, 32) }}
                                        </div>
                                        <div class="text-muted small">
                                            {{ $borrowing->borrow_date?->format('d M Y') ?? '-' }} - {{ $borrowing->return_date?->format('d M Y') ?? '-' }}
                                        </div>
                                    </div>
                                    <span class="badge {{ $statusClass }} text-nowrap">{{ $statusLabel }}</span>
                                </div>
                                <div class="text-muted small mt-2 text-clamp-2" title="{{ $borrowing->book->author }}">
                                    {{ \Illuminate\Support\Str::limit($borrowing->book->author, 30) }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-muted">Belum ada riwayat peminjaman.</div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
