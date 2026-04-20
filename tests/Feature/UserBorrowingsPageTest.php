<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserBorrowingsPageTest extends TestCase
{
    use RefreshDatabase;

    private function useIsolatedViewCache(): void
    {
        $compiledPath = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'peminjaman-views-' . uniqid('', true);

        if (! is_dir($compiledPath)) {
            mkdir($compiledPath, 0777, true);
        }

        config(['view.compiled' => $compiledPath]);
    }

    public function test_user_borrowings_page_only_shows_confirmed_loans(): void
    {
        $this->useIsolatedViewCache();

        $user = User::factory()->create([
            'role' => User::ROLE_USER,
        ]);

        $borrowedBook = Book::create([
            'title' => 'Buku Disetujui',
            'author' => 'Penulis A',
            'publisher' => 'Penerbit A',
            'year' => 2024,
            'stock' => 1,
            'description' => 'Deskripsi',
        ]);

        $pendingBook = Book::create([
            'title' => 'Buku Pending',
            'author' => 'Penulis B',
            'publisher' => 'Penerbit B',
            'year' => 2024,
            'stock' => 1,
            'description' => 'Deskripsi',
        ]);

        $returnedBook = Book::create([
            'title' => 'Buku Dikembalikan',
            'author' => 'Penulis C',
            'publisher' => 'Penerbit C',
            'year' => 2024,
            'stock' => 1,
            'description' => 'Deskripsi',
        ]);

        Borrowing::create([
            'user_id' => $user->id,
            'book_id' => $borrowedBook->id,
            'borrow_date' => now()->subDay()->toDateString(),
            'return_date' => now()->addDays(5)->toDateString(),
            'status' => Borrowing::STATUS_BORROWED,
        ]);

        Borrowing::create([
            'user_id' => $user->id,
            'book_id' => $pendingBook->id,
            'borrow_date' => now()->toDateString(),
            'return_date' => now()->addDays(3)->toDateString(),
            'status' => Borrowing::STATUS_PENDING,
            'request_type' => Borrowing::REQUEST_TYPE_BORROW,
        ]);

        Borrowing::create([
            'user_id' => $user->id,
            'book_id' => $returnedBook->id,
            'borrow_date' => now()->subDays(10)->toDateString(),
            'return_date' => now()->subDays(2)->toDateString(),
            'status' => Borrowing::STATUS_RETURNED,
            'fine_amount' => 0,
        ]);

        $response = $this->actingAs($user)->get(route('user.borrowings.index'));

        $response->assertOk();
        $response->assertSee('Buku Dipinjam');
        $response->assertSee($borrowedBook->title);
        $response->assertSee('Ajukan Pengembalian');
        $response->assertDontSee($pendingBook->title);
        $response->assertDontSee($returnedBook->title);
    }
}
