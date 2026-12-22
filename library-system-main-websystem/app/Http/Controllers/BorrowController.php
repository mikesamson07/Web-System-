<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BorrowController extends Controller
{
    // Function 1: borrow a book
    public function borrow(Request $request, Book $book)
    {
        // Atomic update: only succeeds if nobody has borrowed it yet.
        $updated = Book::whereKey($book->id)
            ->whereNull('borrowed_by')
            ->update([
                'borrowed_by' => $request->user()->id,
                'borrowed_at' => now(),
            ]);

        if (! $updated) {
            return back()->with('success', 'Sorry, that book is already borrowed.');
        }

        return back()->with('success', "You borrowed \"{$book->title}\".");
    }

    // Function 2: return a book (borrower or admin only)
    public function giveBack(Request $request, Book $book)
    {
        $user = $request->user();

        if (! $book->isBorrowed()) {
            return back()->with('success', 'That book is not borrowed.');
        }

        if ($book->borrowed_by !== $user->id && ! $user->isAdmin()) {
            abort(403);
        }

        $book->borrowed_by = null;
        $book->borrowed_at = null;
        $book->save();

        return back()->with('success', "\"{$book->title}\" was returned.");
    }

    // Function 3: list the books the signed-in user has borrowed
    public function mine(Request $request)
    {
        $books = $request->user()
            ->borrowedBooks()
            ->with('category')
            ->orderByDesc('borrowed_at')
            ->get();

        return view('books.mine', compact('books'));
    }
}
