<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::all();
        return view('articles.index', compact('articles'));
    }

    public function create()
    {
        return view('articles.create');
    }

    public function store(Request $request)
    {
        Article::create([
            'title' => $request->title,
            'content' => $request->content,
        ]);

        return redirect('/articles');
    }

    // ================= EDIT =================
    public function edit($id)
    {
        $article = Article::findOrFail($id);
        return view('articles.edit', compact('article'));
    }

    // ================= UPDATE =================
    public function update(Request $request, $id)
    {
        $article = Article::findOrFail($id);

        $article->update([
            'title' => $request->title,
            'content' => $request->content,
        ]);
    }
    public function destroy($id)
{
    $article = Article::findOrFail($id);
    $article->delete();

    return redirect('/articles');
}
}