@extends('layouts.app')

@section('title', 'Redaguoti straipsnį')

@section('content')
    <div class="container mt-4">
        <h2>Redaguoti straipsnį #{{ $article->id }}</h2>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('articles.update', $article) }}" class="mt-3">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Pavadinimas</label>
                <input class="form-control" name="title" value="{{ old('title', $article->title) }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Aprašymas</label>
                <textarea class="form-control" name="description" rows="5" required>{{ old('description', $article->description) }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Publikavimo data</label>
                <input type="date" class="form-control" name="publication_date"
                       value="{{ old('publication_date', $article->publication_date->format('Y-m-d')) }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Autorius</label>
                <select name="author_id" class="form-select" required>
                    @foreach($authors as $author)
                        <option value="{{ $author->id }}" @selected(old('author_id', $article->author_id) == $author->id)>
                            {{ $author->first_name }} {{ $author->last_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button class="btn btn-primary">Atnaujinti</button>
            <a href="{{ route('articles.index') }}" class="btn btn-secondary">Atgal</a>
        </form>
    </div>
@endsection
