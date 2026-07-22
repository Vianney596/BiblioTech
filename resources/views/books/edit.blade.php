@extends('layouts.app')
@section('title', 'Modifier un livre')
@section('content')
    <h1>Modifier {{ $book->titre }}</h1>
    <form action="{{ route('books.update', $book) }}" method="POST">
        @csrf
        @method('PUT')
        @include('books._form')
    </form>
@endsection