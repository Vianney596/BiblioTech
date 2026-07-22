<?php

namespace App\Http\Controllers;
use App\Models\Book;
use App\Models\Author;
use App\Models\Genre;
use App\Models\Loan;
use App\Http\Requests\GenreRequest;
use Illuminate\Http\Request;

class GenreController extends Controller
{
public function index()
{
    $genres = Genre::withCount('books')->get();
    return view('genres.index', compact('genres'));
}

public function create()
{
    return view('genres.create');
}

public function store(GenreRequest $request)
{
    Genre::create($request->validated());
    return redirect()->route('genres.index')->with('success', 'Genre ajouté !');
}

public function show(Genre $genre)
{
    $genre->load('books.author'); // liste des livres de ce genre = le filtre demandé
    return view('genres.show', compact('genre'));
}
}
