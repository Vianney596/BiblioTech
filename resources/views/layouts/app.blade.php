<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>BiblioTech - @yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ route('accueil') }}">📚 BiblioTech</a>
            <div class="navbar-nav">
                <a class="nav-link" href="{{ route('books.index') }}">Livres</a>
                <a class="nav-link" href="{{ route('authors.index') }}">Auteurs</a>
                <a class="nav-link" href="{{ route('genres.index') }}">Genres</a>
            </div>
        </div>
    </nav>

    <div class="container">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @yield('content')
    </div>
</body>
</html>