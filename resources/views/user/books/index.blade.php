@extends('layouts.app')

@section('title', 'Daftar Buku')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <div>
        <h1 class="h3 mb-1">Daftar Buku</h1>
        <p class="text-muted mb-0">Cari dan lihat detail buku yang tersedia.</p>
    </div>
    <div class="d-flex gap-2 flex-wrap align-items-center">
        <a href="{{ route('user.dashboard') }}" class="btn btn-outline-secondary">Kembali ke Dashboard</a>
        <form class="d-flex gap-2 flex-wrap" method="GET">
            <input type="text" name="search" class="form-control" placeholder="Cari buku..." value="{{ request('search') }}">
            <button class="btn btn-primary">Cari</button>
        </form>
    </div>
</div>

<div class="row g-3">
    @forelse ($books as $book)
        <div class="col-lg-4 col-md-6">
            <div class="card h-100">
                @if ($book->getImageUrl())
                    <img src="{{ $book->getImageUrl() }}" class="card-img-top object-fit-cover" style="height: 200px;" alt="{{ $book->title }}">
                @else
                    <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                        <i class="bi bi-book" style="font-size: 2rem; color: #ccc;"></i>
                    </div>
                @endif
                <div class="card-body d-flex flex-column">
                    <h2 class="h5">{{ $book->title }}</h2>
                    <p class="text-muted mb-1">{{ $book->author }}</p>
                    <p class="text-muted small mb-3">{{ $book->publisher ?? '-' }}</p>
                    <div class="mt-auto d-flex justify-content-between align-items-center">
                        <span class="badge text-bg-{{ $book->stock > 0 ? 'success' : 'danger' }}">Stok: {{ $book->stock }}</span>
                        <a href="{{ route('user.books.show', $book) }}" class="btn btn-outline-primary btn-sm">Detail</a>
                    </div>
                </div>

            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-info mb-0">Belum ada buku yang tersedia.</div>
        </div>
    @endforelse
</div>


<div class="mt-5">
    @include('partials.custom-pagination', ['paginator' => $books])
</div>

@endsection
