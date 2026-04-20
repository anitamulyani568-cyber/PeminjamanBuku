<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rules\File;


class BookController extends Controller
{
    public function index(Request $request)
    {
        $books = Book::query()
            ->when($request->string('search')->toString(), function ($query, $search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('title', 'like', "%{$search}%")
                        ->orWhere('author', 'like', "%{$search}%")
                        ->orWhere('publisher', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(6)
            ->withQueryString();

        return view('admin.books.index', compact('books'));
    }

    public function create()
    {
        return view('admin.books.create', [
            'book' => new Book(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateBook($request);

        Book::create($data);

        return redirect()->route('admin.books.index')->with('success', 'Buku berhasil ditambahkan.');
    }

    public function show(Book $book)
    {
        $book->loadCount('borrowings');

        return view('admin.books.show', compact('book'));
    }

    public function edit(Book $book)
    {
        return view('admin.books.edit', compact('book'));
    }

    public function update(Request $request, Book $book)
    {
        $data = $this->validateBook($request, $book);

        // Delete old image only if new image uploaded (and old image is local, not URL)
        if ($request->hasFile('image') && $book->image && !str_starts_with($book->image, 'http')) {
            $this->deleteImage($book->image);
        }

        $book->update($data);

        return redirect()->route('admin.books.index')->with('success', 'Buku berhasil diperbarui.');
    }

    public function destroy(Book $book)
    {
        if ($book->borrowings()->exists()) {
            return back()->with('error', 'Buku tidak bisa dihapus karena masih memiliki riwayat peminjaman.');
        }

        // Delete local image only (not external URLs from seeder)
        if ($book->image && !str_starts_with($book->image, 'http')) {
            $this->deleteImage($book->image);
        }

        $book->delete();

        return redirect()->route('admin.books.index')->with('success', 'Buku berhasil dihapus.');
    }

    private function validateBook(Request $request, ?Book $book = null): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'publisher' => ['nullable', 'string', 'max:255'],
            'year' => ['nullable', 'integer', 'min:1901', 'max:' . ((int) date('Y') + 1)],
            'stock' => ['required', 'integer', 'min:0', 'max:9999'],
            'description' => ['nullable', 'string', 'max:5000'],
            'image' => [
                'nullable',
                File::image()
                    ->max(2048)
                    ->types(['jpeg', 'jpg', 'png', 'webp'])
            ],
        ]);

        if ($request->hasFile('image')) {
            $filename = $this->uploadImage($request->file('image'));
            if ($filename) {
                $data['image'] = $filename;
            }
        }

        return $data;
    }

    private function uploadImage($file): ?string
    {
        try {
            if (!$file->isValid()) {
                Log::error('File not valid', ['error' => $file->getErrorMessage()]);
                return null;
            }

            // Generate filename
            $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $extension = $file->getClientOriginalExtension();
            $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9-_]/', '', $originalName) . '.' . strtolower($extension);

            // Full path untuk storage
            $storagePath = storage_path('app/public/books');

            // Pastikan direktori ada
            if (!is_dir($storagePath)) {
                mkdir($storagePath, 0755, true);
            }

            // Move file langsung
            $file->move($storagePath, $filename);

            // Verify file exists
            if (file_exists($storagePath . '/' . $filename)) {
                Log::info('Image uploaded successfully', ['file' => $filename, 'size' => filesize($storagePath . '/' . $filename)]);
                return $filename;
            } else {
                Log::error('File not found after move', ['filename' => $filename]);
                return null;
            }
        } catch (\Exception $e) {
            Log::error('Image upload error: ' . $e->getMessage(), [
                'file' => $file->getClientOriginalName(),
                'exception' => $e
            ]);
            return null;
        }
    }

    private function deleteImage($filename): bool
    {
        try {
            // Don't delete external URLs (seeder images)
            if (str_starts_with($filename, 'http')) {
                Log::info('External URL image, not deleting', ['url' => $filename]);
                return true;
            }

            $path = storage_path('app/public/books/' . $filename);
            if (file_exists($path)) {
                unlink($path);
                Log::info('Local image deleted', ['file' => $filename]);
                return true;
            }
            
            Log::warning('Local image file not found', ['file' => $filename, 'path' => $path]);
            return false;
        } catch (\Exception $e) {
            Log::error('Image delete error: ' . $e->getMessage(), ['filename' => $filename]);
            return false;
        }
    }
}
