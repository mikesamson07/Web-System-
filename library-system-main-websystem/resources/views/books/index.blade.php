@extends('layouts.app')
@section('title', 'Books')
@section('content')
    <h1>Books</h1>
    <a href="{{ route('books.create') }}" role="button">Add Book</a>
    <form method="GET" action="{{ route('books.index') }}">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search title or author">
        <select name="category">
            <option value="">All categories</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(request('category') == $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        <button type="submit">Search</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>Cover</th>
                <th>Title</th>
                <th>Author</th>
                <th>Year</th>
                <th>Status</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach ($books as $book)
                <tr>
                    <td>
                        @if ($book->cover)
                            <img src="{{ asset('storage/' . $book->cover) }}" alt="{{ $book->title }}" width="60">
                        @endif
                    </td>

                    <td><a href="{{ route('books.show', $book) }}">{{ $book->title }}</a></td>
                    <td>{{ $book->author }}</td>
                    <td>{{ $book->year }}</td>
                    <td>
                        @if ($book->isBorrowed())
                            Borrowed by {{ $book->borrower?->name ?? 'a user' }}
                        @else
                            Available
                        @endif
                    </td>
                    <td>
                        @auth
                            @if (! $book->isBorrowed())
                                <form method="POST" action="{{ route('books.borrow', $book) }}">
                                    @csrf
                                    <button type="submit">Borrow</button>
                                </form>
                            @elseif ($book->borrowed_by === auth()->id() || auth()->user()->isAdmin())
                                <form method="POST" action="{{ route('books.return', $book) }}">
                                    @csrf
                                    <button type="submit">Return</button>
                                </form>
                            @endif
                        @endauth
                        <a href="{{ route('books.edit', $book) }}">Edit</a>
                        @if (auth()->user()?->isAdmin())
                            <form method="POST" action="{{ route('books.destroy', $book) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Delete</button>
                            </form>
                        @endif

                    </td>
                </tr>
            @endforeach

        </tbody>
    </table>
    {{ $books->links('pagination::bootstrap-4') }}
@endsection
