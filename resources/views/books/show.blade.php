@extends('layouts.app')
@section('title', $book->titre)

@section('content')
    <h1>{{ $book->titre }}</h1>
    <p><strong>Auteur :</strong> <a href="{{ route('authors.show', $book->author) }}">{{ $book->author->nom }}</a></p>
    <p><strong>ISBN :</strong> {{ $book->isbn }}</p>
    <p><strong>Année :</strong> {{ $book->annee }}</p>
    <p><strong>Pages :</strong> {{ $book->nb_pages }}</p>
    <p><strong>État :</strong>
        <span class="badge bg-{{ ['neuf' => 'success', 'bon' => 'primary', 'abîmé' => 'danger'][$book->etat] }}">
            {{ $book->etat }}
        </span>
    </p>
    <p><strong>Genres :</strong>
        @foreach($book->genres as $genre)
            <a href="{{ route('genres.show', $genre) }}" class="badge bg-secondary">{{ $genre->nom }}</a>
        @endforeach
    </p>
    <p>{{ $book->resume }}</p>

    <hr>
    <h3>Historique des emprunts</h3>
    <table class="table">
        <thead>
            <tr><th>Emprunteur</th><th>Date emprunt</th><th>Date retour</th><th></th></tr>
        </thead>
        <tbody>
            @forelse($book->loans as $loan)
                <tr>
                    <td>{{ $loan->nom_emprunteur }}</td>
                    <td>{{ $loan->date_emprunt }}</td>
                    <td>
                        @if($loan->date_retour)
                            {{ $loan->date_retour }}
                        @else
                            <span class="badge bg-warning">En cours</span>
                            <form action="{{ route('loans.retour', $loan) }}" method="POST" class="d-inline">
                                @csrf @method('PATCH')
                                <button class="btn btn-sm btn-success">Marquer rendu</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="4">Aucun emprunt pour ce livre.</td></tr>
            @endforelse
        </tbody>
    </table>

    <h4>Nouvel emprunt</h4>
    <form action="{{ route('loans.store') }}" method="POST">
        @csrf
        <input type="hidden" name="book_id" value="{{ $book->id }}">
        <div class="mb-2">
            <label>Nom de l'emprunteur</label>
            <input type="text" name="nom_emprunteur" class="form-control @error('nom_emprunteur') is-invalid @enderror">
            @error('nom_emprunteur') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="mb-2">
            <label>Date d'emprunt</label>
            <input type="date" name="date_emprunt" class="form-control @error('date_emprunt') is-invalid @enderror" value="{{ date('Y-m-d') }}">
            @error('date_emprunt') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <button class="btn btn-primary">Enregistrer l'emprunt</button>
    </form>
@endsection