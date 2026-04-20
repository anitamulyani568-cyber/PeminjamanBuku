@extends('layouts.admin')

@section('page-title', 'Test Upload Gambar')

@section('admin-content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">🧪 Test Upload Gambar</h5>
        <small class="text-muted">Gunakan form ini untuk test apakah upload berfungsi</small>
    </div>
    <div class="card-body">
        <div class="alert alert-warning">
            <strong>⚠️ Catatan:</strong> Ini adalah halaman untuk testing. Hapus setelah fix selesai.
        </div>

        <form action="{{ route('admin.test-upload.upload') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="mb-3">
                <label class="form-label">Pilih Gambar (Max 2MB)</label>
                <input type="file" name="test_image" class="form-control" accept="image/*" required>
            </div>

            <button type="submit" class="btn btn-primary">Test Upload</button>
            <a href="{{ route('admin.test-upload.logs') }}" target="_blank" class="btn btn-secondary">Lihat Logs</a>
        </form>

        @if($errors->any())
            <div class="alert alert-danger mt-3">
                <strong>Validation Errors:</strong>
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
</div>

<div class="card mt-4">
    <div class="card-header">
        <h5 class="mb-0">📁 Files in Storage</h5>
    </div>
    <div class="card-body">
        <p class="text-muted">File yang sudah terupload:</p>
        <ul class="list-group">
            @php
                $booksDir = storage_path('app/public/books');
                $files = @scandir($booksDir);
                $imageFiles = array_filter($files, function($f) {
                    return !in_array($f, ['.', '..', '.gitignore']) && is_file(storage_path('app/public/books/' . $f));
                });
            @endphp

            @forelse($imageFiles as $file)
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <strong>{{ $file }}</strong><br>
                        <small class="text-muted">
                            {{ filesize(storage_path('app/public/books/' . $file)) }} bytes
                        </small>
                    </div>
                    <img src="{{ asset('storage/books/' . $file) }}" style="width: 60px; height: 60px; object-fit: cover;" class="rounded">
                </li>
            @empty
                <li class="list-group-item text-muted">Belum ada file</li>
            @endforelse
        </ul>
    </div>
</div>
@endsection
