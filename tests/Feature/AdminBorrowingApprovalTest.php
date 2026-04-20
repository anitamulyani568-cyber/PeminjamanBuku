<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminBorrowingApprovalTest extends TestCase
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

    public function test_admin_can_approve_request_when_user_is_at_max_active_limit(): void
    {
        $this->useIsolatedViewCache();

        config(['library.max_borrows_per_user' => 3]);

        $admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
        ]);

        $user = User::factory()->create([
            'role' => User::ROLE_USER,
        ]);

        $bookOne = Book::create([
            'title' => 'Buku 1',
            'author' => 'Penulis 1',
            'publisher' => 'Penerbit 1',
            'year' => 2024,
            'stock' => 1,
            'description' => 'Deskripsi',
        ]);

        $bookTwo = Book::create([
            'title' => 'Buku 2',
            'author' => 'Penulis 2',
            'publisher' => 'Penerbit 2',
            'year' => 2024,
            'stock' => 1,
            'description' => 'Deskripsi',
        ]);

        $bookThree = Book::create([
            'title' => 'Buku 3',
            'author' => 'Penulis 3',
            'publisher' => 'Penerbit 3',
            'year' => 2024,
            'stock' => 1,
            'description' => 'Deskripsi',
        ]);

        Borrowing::create([
            'user_id' => $user->id,
            'book_id' => $bookOne->id,
            'borrow_date' => now()->subDay()->toDateString(),
            'return_date' => now()->addDays(5)->toDateString(),
            'status' => Borrowing::STATUS_BORROWED,
        ]);

        Borrowing::create([
            'user_id' => $user->id,
            'book_id' => $bookTwo->id,
            'borrow_date' => now()->subDay()->toDateString(),
            'return_date' => now()->addDays(5)->toDateString(),
            'status' => Borrowing::STATUS_BORROWED,
        ]);

        $pendingBorrowing = Borrowing::create([
            'user_id' => $user->id,
            'book_id' => $bookThree->id,
            'borrow_date' => now()->toDateString(),
            'return_date' => now()->addDays(5)->toDateString(),
            'status' => Borrowing::STATUS_PENDING,
            'request_type' => Borrowing::REQUEST_TYPE_BORROW,
        ]);

        $response = $this->actingAs($admin)->patch(route('admin.borrowings.update-status', $pendingBorrowing), [
            'action' => Borrowing::STATUS_BORROWED,
        ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('borrowings', [
            'id' => $pendingBorrowing->id,
            'status' => Borrowing::STATUS_BORROWED,
        ]);
        $this->assertDatabaseHas('books', [
            'id' => $bookThree->id,
            'stock' => 0,
        ]);
    }
}
