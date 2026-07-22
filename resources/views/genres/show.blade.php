@extends('layouts.app')
@section('title', $genre->nom)
@section('content')
    <h1>Livres — genre {{ $genre->nom }}</h1>
    <ul class="list-group">
        @forelse($genre->books as $book)
            <li class="list-group-item">
                <a href="{{ route('books.show', $book) }}">{{ $book->titre }}</a> — {{ $book->author->nom }}
            </li>
        @empty
            <li class="list-group-item">Aucun livre dans ce genre.</li>
        @endforelse
    </ul>
@endsection