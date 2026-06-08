@extends('layouts.app')

@section('title', 'Pridėti straipsnį')

@section('content')
    <div class="container mt-4">
        <h2>Pridėti straipsnį</h2>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if($authors->isEmpty())
            <div class="alert alert-warning">Pirmiausia pridėkite bent vieną autorių.</div>
            <a href="{{ route('authors.create') }}" class="btn btn-success">Pridėti autorių</a>
        @else
            <form method="POST" action="{{ route('articles.store') }}" class="mt-3">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Pavadinimas</label>
                    <input class="form-control" name="title" value="{{ old('title') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Aprašymas</label>
                    <textarea class="form-control" name="description" rows="5" required>{{ old('description') }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Publikavimo data</label>
                    <input type="date" class="form-control" name="publication_date" value="{{ old('publication_date') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Autorius</label>
                    <select name="author_id" class="form-select" required>
                        @foreach($authors as $author)
                            <option value="{{ $author->id }}" @selected(old('author_id') == $author->id)>
                                {{ $author->first_name }} {{ $author->last_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <button class="btn btn-primary">Pridėti</button>
                <a href="{{ route('articles.index') }}" class="btn btn-secondary">Atgal</a>
            </form>
        @endif
    </div>
@endsection
