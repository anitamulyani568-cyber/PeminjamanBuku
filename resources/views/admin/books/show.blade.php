@extends('layouts.admin')

@section('page-title', 'Detail Buku')

@section('admin-content')
<div class="card">
    <div class="card-body p-4">
        <div class="row g-4">
            @if ($book->getImageUrl())
                <div class="col-12">
                    <img src="{{ $book->getImageUrl() }}" class="img-fluid rounded shadow mb-4" style="max-height: 400px; object-fit: cover;" alt="{{ $book->title }}">
                </div>
            @else
                <div class="col-12">
                    <div class="bg-light rounded shadow mb-4 d-flex align-items-center justify-content-center" style="height: 300px;">
                        <div class="text-center">
                            <i class="bi bi-book" style="font-size: 4rem; color: #ccc;"></i>
                            <p class="text-muted mt-2">Tidak ada gambar sampul</p>
                        </div>
                    </div>
                </div>
            @endif
            <div class="col-md-8">
                <h2 class="h4">{{ $book->title }}</h2>
                <p class="text-muted mb-3">{{ $book->author }} • {{ $book->publisher ?? '-' }}</p>
                <p class="mb-0">{{ $book->description ?? 'Tidak ada deskripsi.' }}</p>
            </div>

            <div class="col-md-4">
                <ul class="list-group">
                    <li class="list-group-item d-flex justify-content-between"><span>Tahun</span><strong>{{ $book->year ?? '-' }}</strong></li>
                    <li class="list-group-item d-flex justify-content-between"><span>Stok</span><strong>{{ $book->stock }}</strong></li>
                    <li class="list-group-item d-flex justify-content-between"><span>Riwayat</span><strong>{{ $book->borrowings_count }}</strong></li>
                </ul>
            </div>
        </div>
        <div class="mt-4">
            <a href="{{ route('admin.books.edit', $book) }}" class="btn btn-warning">Edit</a>
            <a href="{{ route('admin.books.index') }}" class="btn btn-outline-secondary">Kembali</a>
        </div>
    </div>
</div>
@endsection
