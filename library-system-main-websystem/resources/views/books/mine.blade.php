@extends('layouts.app')
@section('title', 'My Borrowed Books')
@section('content')
    <h1>My Borrowed Books</h1>

    @if ($books->isEmpty())
        <p>You have not borrowed any books yet. <a href="{{ route('books.index') }}">Browse books</a></p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Author</th>
                    <th>Category</th>
                    <th>Borrowed on</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($books as $book)
                    <tr>
                        <td><a href="{{ route('books.show', $book) }}">{{ $book->title }}</a></td>
                        <td>{{ $book->author }}</td>
                        <td>{{ $book->category?->name }}</td>
                        <td>{{ $book->borrowed_at?->format('M d, Y') }}</td>
                        <td>
                            <form method="POST" action="{{ route('books.return', $book) }}">
                                @csrf
                                <button type="submit">Return</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection
