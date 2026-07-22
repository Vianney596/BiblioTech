@extends('layouts.app')
@section('title', 'Auteurs')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Auteurs</h1>
        <a href="{{ route('authors.create') }}" class="btn btn-primary">+ Ajouter un auteur</a>
    </div>
    <ul class="list-group">
        @foreach($authors as $author)
            <li class="list-group-item d-flex justify-content-between">
                <a href="{{ route('authors.show', $author) }}">{{ $author->nom }} ({{ $author->nationalite }})</a>
                <span class="badge bg-secondary">{{ $author->books_count }} livre(s)</span>
            </li>
        @endforeach
    </ul>
@endsection