@extends('layouts.app')
@section('title', 'Liste des livres')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Livres</h1>
        <a href="{{ route('books.create') }}" class="btn btn-primary">+ Ajouter un livre</a>
    </div>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>Titre</th>
                <th>Auteur</th>
                <th>Genres</th>
                <th>État</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($books as $book)
                <tr>
                    <td>{{ $book->titre }}</td>
                    <td>{{ $book->author->nom }}</td>
                    <td>
                        @foreach($book->genres as $genre)
                            <span class="badge bg-secondary">{{ $genre->nom }}</span>
                        @endforeach
                    </td>
                    <td>{{ $book->etat }}</td>
                    <td>
                        <a href="{{ route('books.show', $book) }}" class="btn btn-sm btn-info">Voir</a>
                        <a href="{{ route('books.edit', $book) }}" class="btn btn-sm btn-warning">Modifier</a>
                        <form action="{{ route('books.destroy', $book) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer ce livre ?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center">Aucun livre pour l'instant.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection