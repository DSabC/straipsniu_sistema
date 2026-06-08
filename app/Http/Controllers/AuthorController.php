<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Http\Request;

class AuthorController extends Controller
{
    public function index()
    {
        $authors = Author::with(['articles' => function ($query) {
            $query->orderByDesc('publication_date');
        }])
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->get();

        return view('authors.index', compact('authors'));
    }

    public function create()
    {
        return view('authors.create');
    }

    public function store(Request $request)
    {
        Author::create($this->validatedData($request));

        return redirect()->route('authors.index')->with('success', 'Autorius pridėtas.');
    }

    public function edit(Author $author)
    {
        return view('authors.edit', compact('author'));
    }

    public function update(Request $request, Author $author)
    {
        $author->update($this->validatedData($request));

        return redirect()->route('authors.index')->with('success', 'Autorius atnaujintas.');
    }

    public function destroy(Author $author)
    {
        if ($author->articles()->exists()) {
            return redirect()->route('authors.index')
                ->with('error', 'Negalima ištrinti autoriaus, kuris turi straipsnių.');
        }

        $author->delete();

        return redirect()->route('authors.index')->with('success', 'Autorius ištrintas.');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
        ]);
    }
}
