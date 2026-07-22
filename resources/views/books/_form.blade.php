<div class="mb-3">
    <label>Titre</label>
    <input type="text" name="titre" class="form-control @error('titre') is-invalid @enderror"
           value="{{ old('titre', $book->titre ?? '') }}">
    @error('titre') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label>ISBN</label>
    <input type="text" name="isbn" class="form-control @error('isbn') is-invalid @enderror"
           value="{{ old('isbn', $book->isbn ?? '') }}">
    @error('isbn') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label>Année</label>
    <input type="number" name="annee" class="form-control @error('annee') is-invalid @enderror"
           value="{{ old('annee', $book->annee ?? '') }}">
    @error('annee') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label>Résumé</label>
    <textarea name="resume" class="form-control">{{ old('resume', $book->resume ?? '') }}</textarea>
</div>

<div class="mb-3">
    <label>Nombre de pages</label>
    <input type="number" name="nb_pages" class="form-control @error('nb_pages') is-invalid @enderror"
           value="{{ old('nb_pages', $book->nb_pages ?? '') }}">
    @error('nb_pages') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label>État</label>
    <select name="etat" class="form-control">
        @foreach(['neuf', 'bon', 'abîmé'] as $etat)
            <option value="{{ $etat }}" @selected(old('etat', $book->etat ?? '') == $etat)>{{ ucfirst($etat) }}</option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label>Auteur</label>
    <select name="author_id" class="form-control">
        @foreach($authors as $author)
            <option value="{{ $author->id }}" @selected(old('author_id', $book->author_id ?? '') == $author->id)>{{ $author->nom }}</option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label>Genres</label><br>
    @foreach($genres as $genre)
        <div class="form-check form-check-inline">
            <input type="checkbox" name="genres[]" value="{{ $genre->id }}" class="form-check-input"
                   @checked(in_array($genre->id, old('genres', isset($book) ? $book->genres->pluck('id')->toArray() : [])))>
            <label class="form-check-label">{{ $genre->nom }}</label>
        </div>
    @endforeach
</div>

<button class="btn btn-primary">Enregistrer</button>