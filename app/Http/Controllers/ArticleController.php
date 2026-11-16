<?php

namespace App\Http\Controllers;

use App\Actions\Articles\StoreAction;
use App\Actions\Articles\UpdateAction;
use App\Models\Article;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\article\StoreArticleRequest;
use App\Http\Requests\article\UpdateArticleRequest;

class ArticleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $articles = Article::with(['categories', 'user'])->orderByDesc('created_at')->paginate(8);
        return view('public.articles.index', compact('articles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('public.articles.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreArticleRequest $request, StoreAction $action)
    {
        $action->execute($request->validated(), auth()->id(), $request->file('image'));

        return redirect()->route('articles.index')->with('success', 'Article created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Article $article)
    {
        $article->load(['categories', 'user']);
        return view('public.articles.show', compact('article'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Article $article)
    {
        $categories = Category::orderBy('name')->get();
        return view('public.articles.edit', compact('article', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateArticleRequest $request, Article $article, UpdateAction $action)
    {
        if ($article->user_id !== auth()->id()) {
            return redirect()->route('articles.index')->with('error', 'You are not the owner of this article.');
        }

        $action->execute($article, $request->validated(), $request->file('image'));

        return redirect()->route('articles.index')->with('success', 'Article updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Article $article)
    {
        // Supprime aussi le fichier image du disque
        if ($article->image) {
            Storage::disk('public')->delete($article->image);
        }
        $article->delete();
        return redirect()->route('articles.index')->with('success', 'Article deleted successfully.');
    }
}
