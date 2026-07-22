<?php

namespace App\Http\Controllers;
use App\Models\Book;
use App\Models\Author;
use App\Models\Genre;
use App\Http\Requests\AuthorRequest;
use Illuminate\Http\Request;

class AuthorController extends Controller
{
public function index()
{
    $authors = Author::withCount('books')->get(); // withCount = bonus "nb livres par auteur"
    return view('authors.index', compact('authors'));
}

public function create()
{
    return view('authors.create');
}

public function store(AuthorRequest $request)
{
    Author::create($request->validated());
    return redirect()->route('authors.index')->with('success', 'Auteur ajouté !');
}

public function show(Author $author)
{
    $author->load('books');
    return view('authors.show', compact('author'));
}
}
