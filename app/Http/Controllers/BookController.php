<?php

namespace App\Http\Controllers;
use App\Models\Book;
use App\Models\Author;
use App\Models\Genre;
use App\Http\Requests\BookRequest;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
{
    $books = Book::with('author', 'genres')->get();
    return view('books.index', compact('books'));
}

public function create()
{
    $authors = Author::all();
    $genres = Genre::all();
    return view('books.create', compact('authors', 'genres'));
}

public function store(BookRequest $request)
{
    $book = Book::create($request->validated());
    $book->genres()->sync($request->genres ?? []);
    return redirect()->route('books.index')->with('success', 'Livre ajouté !');
}

public function show(Book $book)
{
    $book->load('author', 'genres', 'loans');
    return view('books.show', compact('book'));
}

public function edit(Book $book)
{
    $authors = Author::all();
    $genres = Genre::all();
    return view('books.edit', compact('book', 'authors', 'genres'));
}

public function update(BookRequest $request, Book $book)
{
    $book->update($request->validated());
    $book->genres()->sync($request->genres ?? []);
    return redirect()->route('books.index')->with('success', 'Livre modifié !');
}

public function destroy(Book $book)
{
    $book->delete();
    return redirect()->route('books.index')->with('success', 'Livre supprimé !');
}
}
