@extends('layouts.app')

@section('title', 'Autoriai')

@section('content')
    <div class="mb-3">
        <h2>Autoriai</h2>
        <a href="{{ route('authors.create') }}" class="btn btn-success">Pridėti autorių</a>
    </div>

    <table class="table table-bordered">
        <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Vardas</th>
            <th>Pavardė</th>
            <th>Straipsniai</th>
            <th>Veiksmai</th>
        </tr>
        </thead>
        <tbody>
        @forelse($authors as $author)
            <tr>
                <td>{{ $author->id }}</td>
                <td>{{ $author->first_name }}</td>
                <td>{{ $author->last_name }}</td>
                <td>
                    @forelse($author->articles as $article)
                        <div>{{ $article->title }}</div>
                    @empty
                        <span class="text-muted">Straipsnių nėra</span>
                    @endforelse
                </td>
                <td>
                    <a href="{{ route('authors.edit', $author) }}" class="btn btn-warning">Redaguoti</a>
                    <form action="{{ route('authors.destroy', $author) }}" method="POST" class="d-inline" onsubmit="return confirm('Tikrai ištrinti?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger">Trinti</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center">Autorių dar nėra.</td></tr>
        @endforelse
        </tbody>
    </table>
@endsection
