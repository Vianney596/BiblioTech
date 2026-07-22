@extends('layouts.app')
@section('title', 'Ajouter un auteur')
@section('content')
    <h1>Ajouter un genre de livre</h1>
    <form action="{{ route('genres.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Nom</label>
            <input type="text" name="nom" class="form-control @error('nom') is-invalid @enderror" value="{{ old('nom') }}">
            @error('nom') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
       
        <button class="btn btn-primary">Enregistrer</button>
    </form>
@endsection