@extends('layouts.app')
@section('title', 'Ajouter un auteur')
@section('content')
    <h1>Ajouter un auteur</h1>
    <form action="{{ route('authors.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Nom</label>
            <input type="text" name="nom" class="form-control @error('nom') is-invalid @enderror" value="{{ old('nom') }}">
            @error('nom') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3">
            <label>Nationalité</label>
            <input type="text" name="nationalite" class="form-control @error('nationalite') is-invalid @enderror" value="{{ old('nationalite') }}">
            @error('nationalite') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3">
            <label>Année de naissance</label>
            <input type="number" name="annee_naissance" class="form-control @error('annee_naissance') is-invalid @enderror" value="{{ old('annee_naissance') }}">
            @error('annee_naissance') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <button class="btn btn-primary">Enregistrer</button>
    </form>
@endsection