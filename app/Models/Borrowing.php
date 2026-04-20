<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Borrowing extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 'pending';
    public const STATUS_BORROWED = 'borrowed';
    public const STATUS_RETURNED = 'returned';
    public const REQUEST_TYPE_BORROW = 'borrow';
    public const REQUEST_TYPE_RETURN = 'return';

    protected $fillable = [
        'user_id',
        'book_id',
        'borrow_date',
        'return_date',
        'status',
        'request_type',
        'fine_amount',
    ];

    protected $casts = [
        'borrow_date' => 'date',
        'return_date' => 'date',
        'fine_amount' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    /**
     * Check if this is a return request (status pending with future return_date from current borrow_date)
     */
    public function isReturnRequest(): bool
    {
        if ($this->status !== self::STATUS_PENDING) {
            return false;
        }

        if ($this->request_type === self::REQUEST_TYPE_RETURN) {
            return true;
        }

        if ($this->request_type === self::REQUEST_TYPE_BORROW) {
            return false;
        }

        return $this->borrow_date < now()->startOfDay();
    }

    /**
     * Check if this is a borrow request (status pending with no return_date or return_date == borrow_date)
     */
    public function isBorrowRequest(): bool
    {
        if ($this->status !== self::STATUS_PENDING) {
            return false;
        }

        if ($this->request_type === self::REQUEST_TYPE_BORROW) {
            return true;
        }

        if ($this->request_type === self::REQUEST_TYPE_RETURN) {
            return false;
        }

        return $this->borrow_date >= now()->startOfDay();
    }

    /**
     * Check if borrowing is active (currently borrowed)
     */
    public function isActive(): bool
    {
        return $this->status === self::STATUS_BORROWED;
    }

    /**
     * Check if borrowing is overdue
     */
    public function isOverdue(): bool
    {
        if ($this->status !== self::STATUS_BORROWED) {
            return false;
        }

        return now()->startOfDay() > $this->return_date;
    }

    /**
     * Calculate late days (0 if returned on time)
     */
    public function getLatedays(): int
    {
        if ($this->status !== self::STATUS_RETURNED) {
            return 0;
        }

        // If actual return_date (now during return) is after planned return_date
        $lateDays = $this->return_date->diffInDays(now()->toDateString(), false);
        
        return max(0, $lateDays);
    }

    /**
     * Get remaining days until due (for active borrowings)
     */
    public function getRemainingDays(): int
    {
        if ($this->status !== self::STATUS_BORROWED) {
            return 0;
        }

        $remaining = now()->startOfDay()->diffInDays($this->return_date, false);
        
        return $remaining;
    }

    /**
     * Check if can be returned today
     */
    public function canBeReturnedToday(): bool
    {
        return $this->isActive() && now()->startOfDay() >= $this->borrow_date;
    }

    /**
     * Get active/pending borrowings for a user
     */
    public static function getActiveBorrowingsForUser($userId)
    {
        return static::where('user_id', $userId)
            ->whereIn('status', [self::STATUS_PENDING, self::STATUS_BORROWED])
            ->count();
    }

    /**
     * Check if user has active borrow for this book
     */
    public static function hasActiveBorrowForBook($userId, $bookId)
    {
        return static::where('user_id', $userId)
            ->where('book_id', $bookId)
            ->whereIn('status', [self::STATUS_PENDING, self::STATUS_BORROWED])
            ->exists();
    }
}
