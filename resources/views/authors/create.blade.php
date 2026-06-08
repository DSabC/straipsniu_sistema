@extends('layouts.app')

@section('title', 'Pridėti autorių')

@section('content')
    <div class="container mt-4">
        <h2>Pridėti autorių</h2>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('authors.store') }}" class="mt-3">
            @csrf

            <div class="mb-3">
                <label class="form-label">Vardas</label>
                <input class="form-control" name="first_name" value="{{ old('first_name') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Pavardė</label>
                <input class="form-control" name="last_name" value="{{ old('last_name') }}" required>
            </div>

            <button class="btn btn-primary">Pridėti</button>
            <a href="{{ route('authors.index') }}" class="btn btn-secondary">Atgal</a>
        </form>
    </div>
@endsection
