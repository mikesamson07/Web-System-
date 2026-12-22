@extends('layouts.app')
@section('title', $book->title)
@section('content')
    <h1>{{ $book->title }}</h1>
    @if ($book->cover)
        <img src="{{ asset('storage/' . $book->cover) }}" alt="{{ $book->title }}" width="120">
    @endif

    <p>By {{ $book->author }}, {{ $book->year }}</p>
    <p>
        Status:
        @if ($book->isBorrowed())
            Borrowed by {{ $book->borrower?->name ?? 'a user' }}
            @if ($book->borrowed_at)
                on {{ $book->borrowed_at->format('M d, Y') }}
            @endif
        @else
            Available
        @endif
    </p>

    @auth
        @if (! $book->isBorrowed())
            <form method="POST" action="{{ route('books.borrow', $book) }}">
                @csrf
                <button type="submit">Borrow this book</button>
            </form>
        @elseif ($book->borrowed_by === auth()->id() || auth()->user()->isAdmin())
            <form method="POST" action="{{ route('books.return', $book) }}">
                @csrf
                <button type="submit">Return this book</button>
            </form>
        @endif
    @endauth

    <a href="{{ route('books.edit', $book) }}">Edit this book</a>
@endsection
