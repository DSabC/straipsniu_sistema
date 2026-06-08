<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Author;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index(Request $request)
    {
        $authorId = $request->integer('author_id');
        $authors = Author::orderBy('last_name')->orderBy('first_name')->get();
        $articles = Article::with('author')
            ->when($authorId, fn ($query) => $query->where('author_id', $authorId))
            ->orderByDesc('publication_date')
            ->get();

        return view('articles.index', compact('articles', 'authors', 'authorId'));
    }

    public function create()
    {
        $authors = Author::orderBy('last_name')->orderBy('first_name')->get();

        return view('articles.create', compact('authors'));
    }

    public function store(Request $request)
    {
        Article::create($this->validatedData($request));

        return redirect()->route('articles.index')->with('success', 'Straipsnis pridėtas.');
    }

    public function edit(Article $article)
    {
        $authors = Author::orderBy('last_name')->orderBy('first_name')->get();

        return view('articles.edit', compact('article', 'authors'));
    }

    public function update(Request $request, Article $article)
    {
        $article->update($this->validatedData($request));

        return redirect()->route('articles.index')->with('success', 'Straipsnis atnaujintas.');
    }

    public function destroy(Article $article)
    {
        $article->delete();

        return redirect()->route('articles.index')->with('success', 'Straipsnis ištrintas.');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'publication_date' => ['required', 'date'],
            'author_id' => ['required', 'exists:authors,id'],
        ]);
    }
}
