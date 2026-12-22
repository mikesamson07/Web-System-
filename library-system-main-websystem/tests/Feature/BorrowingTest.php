<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BorrowingTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_borrow_an_available_book(): void
    {
        $user = User::factory()->create();
        $book = Book::factory()->create();

        $this->actingAs($user)->post(route('books.borrow', $book))
            ->assertRedirect();

        $this->assertSame($user->id, $book->fresh()->borrowed_by);
    }

    public function test_cannot_borrow_a_book_that_is_already_borrowed(): void
    {
        $first = User::factory()->create();
        $second = User::factory()->create();
        $book = Book::factory()->create();

        $this->actingAs($first)->post(route('books.borrow', $book));
        $this->actingAs($second)->post(route('books.borrow', $book));

        $this->assertSame($first->id, $book->fresh()->borrowed_by);
    }

    public function test_borrower_can_return_but_others_cannot(): void
    {
        $borrower = User::factory()->create();
        $other = User::factory()->create();
        $book = Book::factory()->create();

        $this->actingAs($borrower)->post(route('books.borrow', $book));

        $this->actingAs($other)->post(route('books.return', $book))
            ->assertForbidden();
        $this->assertNotNull($book->fresh()->borrowed_by);

        $this->actingAs($borrower)->post(route('books.return', $book));
        $this->assertNull($book->fresh()->borrowed_by);
    }

    public function test_my_books_page_lists_only_my_books(): void
    {
        $user = User::factory()->create();
        $mine = Book::factory()->create(['title' => 'Mine Book']);
        $notMine = Book::factory()->create(['title' => 'Other Book']);

        $this->actingAs($user)->post(route('books.borrow', $mine));

        $this->actingAs($user)->get(route('books.mine'))
            ->assertOk()
            ->assertSee('Mine Book')
            ->assertDontSee('Other Book');
    }
}
