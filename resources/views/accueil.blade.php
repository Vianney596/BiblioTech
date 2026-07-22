@extends('layouts.app')
@section('title', 'Accueil')

@section('content')
    <div class="text-center mb-5">
        <h1>📚 Bienvenue sur BiblioTech</h1>
        <p class="text-muted">La gestion de la bibliothèque du département</p>
    </div>

    <div class="row text-center mb-5">
        <div class="col">
            <div class="card p-3">
                <h2>{{ $stats['books'] }}</h2>
                <p>Livres</p>
            </div>
        </div>
        <div class="col">
            <div class="card p-3">
                <h2>{{ $stats['authors'] }}</h2>
                <p>Auteurs</p>
            </div>
        </div>
        <div class="col">
            <div class="card p-3">
                <h2>{{ $stats['genres'] }}</h2>
                <p>Genres</p>
            </div>
        </div>
        <div class="col">
            <div class="card p-3">
                <h2>{{ $stats['loans_en_cours'] }}</h2>
                <p>Emprunts en cours</p>
            </div>
        </div>
    </div>

    <h3>Derniers livres ajoutés</h3>
    <ul class="list-group mb-4">
        @forelse($derniers_livres as $book)
            <li class="list-group-item">
                <a href="{{ route('books.show', $book) }}">{{ $book->titre }}</a> — {{ $book->author->nom }}
            </li>
        @empty
            <li class="list-group-item">Aucun livre pour l'instant. <a href="{{ route('books.create') }}">Ajoutes-en un !</a></li>
        @endforelse
    </ul>

    <div class="text-center">
        <a href="{{ route('books.index') }}" class="btn btn-primary">Voir tous les livres</a>
        <a href="{{ route('authors.index') }}" class="btn btn-outline-secondary">Voir les auteurs</a>
        <a href="{{ route('genres.index') }}" class="btn btn-outline-secondary">Voir les genres</a>
    </div>
@endsection