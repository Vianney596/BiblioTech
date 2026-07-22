<?php

namespace App\Http\Controllers;
use App\Models\Book;
use App\Models\Author;
use App\Models\Genre;
use App\Models\Loan;
use App\Http\Requests\LoanRequest;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    //
    public function store(LoanRequest $request)
{
    Loan::create($request->validated());
    return redirect()->back()->with('success', 'Emprunt enregistré !');
}

public function retour(Loan $loan)
{
    $loan->update(['date_retour' => now()]);
    return redirect()->back()->with('success', 'Retour enregistré !');
}
}
