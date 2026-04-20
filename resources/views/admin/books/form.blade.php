@php
    $isEdit = $book->exists;
@endphp

<!-- Debug Info -->
@include('admin.books.debug-upload')

<form method="POST" action="{{ $isEdit ? route('admin.books.update', $book) : route('admin.books.store') }}"
    enctype="multipart/form-data">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Judul <span class="text-danger">*</span></label>
            <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                value="{{ old('title', $book->title) }}" required>
            @error('title')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-6">
            <label class="form-label">Penulis <span class="text-danger">*</span></label>
            <input type="text" name="author" class="form-control @error('author') is-invalid @enderror"
                value="{{ old('author', $book->author) }}" required>
            @error('author')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-6">
            <label class="form-label">Penerbit</label>
            <input type="text" name="publisher" class="form-control @error('publisher') is-invalid @enderror"
                value="{{ old('publisher', $book->publisher) }}">
            @error('publisher')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-3">
            <label class="form-label">Tahun</label>
            <input type="number" name="year" class="form-control @error('year') is-invalid @enderror"
                value="{{ old('year', $book->year) }}" min="1901" max="{{ date('Y') + 1 }}">
            @error('year')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-3">
            <label class="form-label">Stok <span class="text-danger">*</span></label>
            <input type="number" name="stock" class="form-control @error('stock') is-invalid @enderror"
                value="{{ old('stock', $book->stock ?? 0) }}" min="0" max="9999" required>
            @error('stock')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-12">
            <label class="form-label">Sampul/Foto Buku <small class="text-muted">(JPEG, PNG, WEBP - Max
                    2MB)</small></label>
            <input type="file" name="image" class="form-control @error('image') is-invalid @enderror"
                accept="image/jpeg,image/png,image/webp">
            @error('image')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            @if ($book->getImageUrl())
                <div class="mt-2">
                    <img src="{{ $book->getImageUrl() }}" class="img-thumbnail"
                        style="max-width: 100px; max-height: 150px; object-fit: cover;">
                    <small class="d-block text-muted mt-1">Gambar saat ini</small>
                </div>
            @else
                <small class="text-muted d-block mt-1">Belum ada gambar</small>
            @endif
        </div>
        <div class="col-12">
            <label class="form-label">Deskripsi <small class="text-muted">(Max 5000 karakter)</small></label>
            <textarea name="description" rows="5" class="form-control @error('description') is-invalid @enderror"
                maxlength="5000">{{ old('description', $book->description) }}</textarea>
            @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            <small class="text-muted d-block mt-1"><span id="charCount">0</span>/5000 karakter</small>
        </div>
    </div>

    <div class="mt-4 d-flex gap-2">
        <button type="submit" class="btn btn-primary">{{ $isEdit ? 'Update' : 'Simpan' }}</button>
        <a href="{{ route('admin.books.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </div>
</form>

<script>
    const descriptionField = document.querySelector('textarea[name="description"]');
    const charCount = document.getElementById('charCount');

    if (descriptionField) {
        descriptionField.addEventListener('input', function() {
            charCount.textContent = this.value.length;
        });
        // Initialize on page load
        charCount.textContent = descriptionField.value.length;
    }
</script>
