@extends('layouts.app')

@section('title', 'Buku Dipinjam')

@section('content')
<div class="card">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h1 class="h3 mb-1">Buku Dipinjam</h1>
                <p class="text-muted mb-0">Daftar buku yang sudah disetujui admin dan masih aktif kamu pinjam.</p>
            </div>
            <a href="{{ route('user.books.index') }}" class="btn btn-outline-primary">Cari Buku</a>
        </div>

        <div class="alert alert-info mb-4">
            Buku yang muncul di sini adalah peminjaman yang sudah dikonfirmasi admin. Dari tabel ini kamu bisa mengajukan pengembalian.
        </div>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Buku</th>
                        <th>Pinjam</th>
                        <th>Jatuh Tempo</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($borrowings as $borrowing)
                        <tr>
                            <td>
                                <strong class="text-truncate d-block" style="max-width: 320px;" title="{{ $borrowing->book->title }}">{{ $borrowing->book->title }}</strong>
                                <div class="text-muted small text-truncate" style="max-width: 320px;" title="{{ $borrowing->book->author }}">{{ $borrowing->book->author }}</div>
                            </td>
                            <td class="text-nowrap">{{ $borrowing->borrow_date?->format('d M Y') }}</td>
                            <td>
                                {{ $borrowing->return_date?->format('d M Y') }}
                                @if ($borrowing->isOverdue())
                                    <div class="small text-danger fw-semibold">Terlambat</div>
                                @else
                                    <div class="small text-muted">{{ $borrowing->getRemainingDays() }} hari tersisa</div>
                                @endif
                            </td>
                            <td>
                                @if ($borrowing->isOverdue())
                                    <span class="badge text-bg-danger">Terlambat</span>
                                @else
                                    <span class="badge text-bg-primary">Sedang Dipinjam</span>
                                @endif
                            </td>
                            <td>
                                <form method="POST" action="{{ route('user.borrowings.request-return', $borrowing) }}" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="return_date" value="{{ now()->format('Y-m-d') }}">
                                    <button class="btn btn-sm btn-warning">Ajukan Pengembalian</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Belum ada buku yang sedang dipinjam.</td>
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
