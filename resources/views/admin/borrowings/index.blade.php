@extends('layouts.admin')

@section('page-title', 'Data Peminjaman')

@section('admin-content')
@php
    $statusLabels = [
        '' => 'Semua Status',
        'pending' => 'Menunggu Persetujuan',
        'pending_return' => 'Menunggu Pengembalian',
        'borrowed' => 'Sedang Dipinjam',
        'returned' => 'Dikembalikan',
    ];
@endphp

<div class="card">
    <div class="card-body p-4">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
            <div>
                <span class="soft-badge bg-white text-dark mb-3">Data Peminjaman</span>
                <h4 class="mb-1">Kelola semua peminjaman</h4>
                <p class="text-muted mb-0">Pantau permintaan pinjam, pengembalian, dan status aktif dari satu halaman.</p>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.borrowings.index') }}" class="btn btn-outline-secondary">Reset Filter</a>
            </div>
        </div>

        <div class="alert alert-info mb-4">
            <strong>Catatan:</strong>
            <span class="badge text-bg-secondary">Menunggu Persetujuan</span> adalah permintaan pinjam yang belum disetujui,
            <span class="badge text-bg-warning">Menunggu Pengembalian</span> adalah pengajuan balik dari user,
            dan <span class="badge text-bg-primary">Sedang Dipinjam</span> menandakan buku masih aktif dipinjam.
        </div>

        <form method="GET" class="row g-3 align-items-end mb-4">
            <div class="col-lg-6">
                <label class="form-label">Cari</label>
                <input
                    type="text"
                    name="search"
                    class="form-control"
                    placeholder="Cari user atau buku..."
                    value="{{ request('search') }}"
                >
            </div>
            <div class="col-lg-4">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    @foreach ($statusLabels as $value => $label)
                        <option value="{{ $value }}" @selected(request('status', '') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-lg-2 d-grid">
                <button class="btn btn-primary">Terapkan</button>
            </div>
        </form>

        <div class="table-responsive admin-borrowings-table">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Buku</th>
                        <th>Pinjam</th>
                        <th>Kembali</th>
                        <th>Status</th>
                        <th>Denda</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($borrowings as $borrowing)
                        @php
                            if ($borrowing->status === 'pending' && $borrowing->isBorrowRequest()) {
                                $statusLabel = 'Menunggu Persetujuan';
                                $statusClass = 'text-bg-secondary';
                                $statusNote = 'Permintaan pinjam';
                            } elseif ($borrowing->status === 'pending' && $borrowing->isReturnRequest()) {
                                $statusLabel = 'Menunggu Pengembalian';
                                $statusClass = 'text-bg-warning';
                                $statusNote = 'Pengajuan user';
                            } elseif ($borrowing->status === 'borrowed') {
                                $statusLabel = 'Sedang Dipinjam';
                                $statusClass = 'text-bg-primary';
                                $statusNote = 'Aktif di user';
                            } elseif ($borrowing->status === 'returned') {
                                $statusLabel = 'Dikembalikan';
                                $statusClass = 'text-bg-success';
                                $statusNote = 'Selesai';
                            } else {
                                $statusLabel = 'Unknown';
                                $statusClass = 'text-bg-secondary';
                                $statusNote = 'Periksa data';
                            }
                        @endphp
                        <tr>
                            <td class="min-w-0">
                                <strong class="d-block text-truncate" style="max-width: 220px;" title="{{ $borrowing->user->name }}">
                                    {{ \Illuminate\Support\Str::limit($borrowing->user->name, 26) }}
                                </strong>
                                <div class="text-muted small text-truncate" style="max-width: 220px;" title="{{ $borrowing->user->email }}">
                                    {{ \Illuminate\Support\Str::limit($borrowing->user->email, 28) }}
                                </div>
                            </td>
                            <td class="min-w-0">
                                <strong class="d-block text-truncate" style="max-width: 260px;" title="{{ $borrowing->book->title }}">
                                    {{ \Illuminate\Support\Str::limit($borrowing->book->title, 32) }}
                                </strong>
                                <div class="text-muted small text-truncate" style="max-width: 260px;" title="{{ $borrowing->book->author }}">
                                    {{ \Illuminate\Support\Str::limit($borrowing->book->author, 30) }}
                                </div>
                            </td>
                            <td class="text-nowrap">{{ $borrowing->borrow_date?->format('d M Y') ?? '-' }}</td>
                            <td class="text-nowrap">{{ $borrowing->return_date?->format('d M Y') ?? '-' }}</td>
                            <td>
                                <div class="d-flex flex-column gap-1">
                                    <span class="badge {{ $statusClass }} text-nowrap">{{ $statusLabel }}</span>
                                    <small class="text-muted">{{ $statusNote }}</small>
                                </div>
                            </td>
                            <td>
                                @if ($borrowing->fine_amount > 0)
                                    <span class="badge bg-danger">Rp {{ number_format($borrowing->fine_amount) }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="text-nowrap">
                                <div class="d-flex flex-wrap gap-2">
                                    <a href="{{ route('admin.borrowings.show', $borrowing) }}" class="btn btn-sm btn-outline-primary">
                                        Detail
                                    </a>

                                    @if ($borrowing->status === 'pending' && $borrowing->isBorrowRequest() && $borrowing->borrow_date >= now()->startOfDay() && $borrowing->return_date > $borrowing->borrow_date)
                                        <form method="POST" action="{{ route('admin.borrowings.update-status', $borrowing) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="action" value="borrowed">
                                            <button class="btn btn-sm btn-success">Setujui</button>
                                        </form>
                                    @endif

                                    @if ($borrowing->status === 'borrowed' || ($borrowing->status === 'pending' && $borrowing->isReturnRequest()))
                                        <form method="POST" action="{{ route('admin.borrowings.update-status', $borrowing) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="action" value="returned">
                                            <button class="btn btn-sm btn-primary">Kembalikan</button>
                                        </form>
                                    @endif

                                    @if ($borrowing->status === 'returned')
                                        <form method="POST" action="{{ route('admin.borrowings.destroy', $borrowing) }}" onsubmit="return confirm('Yakin hapus data peminjaman ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-danger">Hapus</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Belum ada data peminjaman.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="mt-4">
    @include('partials.custom-pagination', ['paginator' => $borrowings, 'itemLabel' => 'peminjaman'])
</div>
@endsection
