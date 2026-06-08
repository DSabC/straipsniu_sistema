@extends('layouts.app')

@section('title', 'Redaguoti autorių')

@section('content')
    <div class="container mt-4">
        <h2>Redaguoti autorių #{{ $author->id }}</h2>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('authors.update', $author) }}" class="mt-3">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Vardas</label>
                <input class="form-control" name="first_name" value="{{ old('first_name', $author->first_name) }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Pavardė</label>
                <input class="form-control" name="last_name" value="{{ old('last_name', $author->last_name) }}" required>
            </div>

            <button class="btn btn-primary">Atnaujinti</button>
            <a href="{{ route('authors.index') }}" class="btn btn-secondary">Atgal</a>
        </form>
    </div>
@endsection
