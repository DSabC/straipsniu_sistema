@extends('layouts.app')

@section('title', 'Straipsniai')

@section('content')
    <div class="mb-3">
        <h2>Straipsniai</h2>
        <a href="{{ route('articles.create') }}" class="btn btn-success">Pridėti straipsnį</a>
    </div>

    <form method="GET" action="{{ route('articles.index') }}" class="row g-2 mb-3">
        <div class="col-md-5">
            <select name="author_id" class="form-select">
                <option value="">Visi autoriai</option>
                @foreach($authors as $author)
                    <option value="{{ $author->id }}" @selected($authorId === $author->id)>
                        {{ $author->first_name }} {{ $author->last_name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-auto">
            <button class="btn btn-primary">Filtruoti</button>
            <a href="{{ route('articles.index') }}" class="btn btn-secondary">Išvalyti</a>
        </div>
    </form>

    <table class="table table-bordered">
        <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Pavadinimas</th>
            <th>Aprašymas</th>
            <th>Publikavimo data</th>
            <th>Autorius</th>
            <th>Veiksmai</th>
        </tr>
        </thead>
        <tbody>
        @forelse($articles as $article)
            <tr>
                <td>{{ $article->id }}</td>
                <td>{{ $article->title }}</td>
                <td>{{ $article->description }}</td>
                <td>{{ $article->publication_date->format('Y-m-d') }}</td>
                <td>{{ $article->author->first_name }} {{ $article->author->last_name }}</td>
                <td>
                    <a href="{{ route('articles.edit', $article) }}" class="btn btn-warning">Redaguoti</a>
                    <form action="{{ route('articles.destroy', $article) }}" method="POST" class="d-inline" onsubmit="return confirm('Tikrai ištrinti?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger">Trinti</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center">Straipsnių dar nėra.</td></tr>
        @endforelse
        </tbody>
    </table>
@endsection
