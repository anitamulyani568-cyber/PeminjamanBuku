@extends('layouts.admin')

@section('page-title', 'Kelola Buku')

@section('admin-content')
<div class="card mb-4">
    <div class="card-body">
        <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
            <form class="d-flex gap-2 flex-wrap" method="GET">
                <input type="text" name="search" class="form-control" placeholder="Cari buku..." value="{{ request('search') }}">
                <button class="btn btn-outline-primary">Cari</button>
            </form>
            <a href="{{ route('admin.books.create') }}" class="btn btn-primary">Tambah Buku</a>
        </div>

        <div class="row g-3">
            @forelse ($books as $book)
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm border-0">
                        <div class="position-relative" style="height: 200px; background: #f8f9fa; overflow: hidden;">
                            @if ($book->getImageUrl())
                                <img src="{{ $book->getImageUrl() }}" class="w-100 h-100" style="object-fit: cover;" alt="{{ $book->title }}">
                            @else
                                <div class="w-100 h-100 d-flex align-items-center justify-content-center">
                                    <i class="bi bi-book" style="font-size: 3rem; color: #ccc;"></i>
                                </div>
                            @endif
                            <span class="badge position-absolute top-0 end-0 m-2 text-bg-{{ $book->stock > 0 ? 'success' : 'danger' }}">Stok: {{ $book->stock }}</span>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <h6 class="card-title text-truncate" title="{{ $book->title }}">{{ $book->title }}</h6>
                            <p class="card-text small text-muted mb-2">
                                <strong>Penulis:</strong> {{ $book->author }}
                            </p>
                            <p class="card-text small text-muted mb-2">
                                <strong>Penerbit:</strong> {{ $book->publisher ?? '-' }}
                            </p>
                            <p class="card-text small text-muted mb-2">
                                <strong>Tahun:</strong> {{ $book->year ?? '-' }}
                            </p>
                            @if ($book->description)
                                <p class="card-text small flex-grow-1" style="max-height: 60px; overflow: hidden; text-overflow: ellipsis;">
                                    {{ Str::limit($book->description, 80) }}
                                </p>
                            @endif
                            <div class="d-flex gap-2 mt-auto">
                                <a href="{{ route('admin.books.show', $book) }}" class="btn btn-sm btn-outline-secondary flex-grow-1">Detail</a>
                                <a href="{{ route('admin.books.edit', $book) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('admin.books.destroy', $book) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-sm btn-danger" onclick="if(confirm('Hapus buku ini? Pastikan buku tidak ada riwayat peminjaman.')) this.parentElement.submit();">Hapus</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info text-center py-5">
                        <i class="bi bi-info-circle" style="font-size: 2rem;"></i>
                        <p class="mt-3 mb-0">Belum ada buku. <a href="{{ route('admin.books.create') }}">Tambah buku baru</a></p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</div>

@include('partials.custom-pagination', ['paginator' => $books])
@endsection
