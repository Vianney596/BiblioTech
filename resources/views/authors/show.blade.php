@extends('layouts.app')
@section('title', $author->nom)
@section('content')
    <h1>{{ $author->nom }}</h1>
    <p>{{ $author->nationalite }} — né(e) en {{ $author->annee_naissance }}</p>
    <h3>Livres</h3>
    <ul class="list-group">
        @forelse($author->books as $book)
            <li class="list-group-item">
                <a href="{{ route('books.show', $book) }}">{{ $book->titre }}</a>
            </li>
        @empty
            <li class="list-group-item">Aucun livre pour cet auteur.</li>
        @endforelse
    </ul>
@endsection