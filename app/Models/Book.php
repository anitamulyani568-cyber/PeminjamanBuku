<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'author',
        'publisher',
        'year',
        'stock',
        'description',
        'image',
    ];


    protected $casts = [
        'year' => 'integer',
        'stock' => 'integer',
    ];

    public function borrowings()
    {
        return $this->hasMany(Borrowing::class);
    }

    /**
     * Get image URL - handle both external URL and local storage
     */
    public function getImageUrl(): ?string
    {
        if (!$this->image) {
            return null;
        }

        // If image starts with http, it's an external URL
        if (str_starts_with($this->image, 'http')) {
            return $this->image;
        }

        // Otherwise treat as local storage filename
        return asset('storage/books/' . $this->image);
    }

    /**
     * Check if image exists (for local files only)
     */
    public function hasLocalImage(): bool
    {
        if (!$this->image || str_starts_with($this->image, 'http')) {
            return false;
        }

        return file_exists(public_path('storage/books/' . $this->image));
    }
}

