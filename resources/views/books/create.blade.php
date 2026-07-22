@extends('layouts.app')
@section('title', 'Ajouter un livre')
@section('content')
    <h1>Ajouter un livre</h1>
    <form action="{{ route('books.store') }}" method="POST">
        @csrf
        @include('books._form')
    </form>
@endsection