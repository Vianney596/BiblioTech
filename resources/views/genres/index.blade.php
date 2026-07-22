@extends('layouts.app')
@section('title', 'Auteurs')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Genres</h1>
        <a href="{{ route('genres.create') }}" class="btn btn-primary">+ Ajouter un genre</a>
    </div>
    <ul class="list-group">
        @forelse($genres as $genre)
            <li class="list-group-item d-flex justify-content-between">
                <a href="{{ route('genres.show', $genre) }}">{{ $genre->nom }}</a>
                <span class="badge bg-secondary">{{ $genre->books_count }} livre(s)</span>
            </li>
        @empty
            <li class="list-group-item">Aucun genre disponible.</li>
        @endforelse
    </ul>
@endsection