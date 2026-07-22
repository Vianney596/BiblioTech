<?php
use App\Http\Controllers\LoanController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\GenreController;
use App\Models\Book;
use App\Models\Author;
use App\Models\Genre;
use App\Models\Loan;


Route::resource('authors', AuthorController::class)->only(['index', 'create', 'store', 'show']);

Route::resource('genres', GenreController::class)->only(['index', 'create', 'store', 'show']);

Route::resource('books', BookController::class);

Route::post('/loans', [LoanController::class, 'store'])->name('loans.store');

Route::patch('/loans/{loan}/retour', [LoanController::class, 'retour'])->name('loans.retour'); 

Route::get('/', function () {
    $stats = [
        'books' => Book::count(),
        'authors' => Author::count(),
        'genres' => Genre::count(),
        'loans_en_cours' => Loan::whereNull('date_retour')->count(),
    ];
    $derniers_livres = Book::latest()->take(5)->get();

    return view('accueil', compact('stats', 'derniers_livres'));
})->name('accueil');