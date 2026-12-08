<?php

namespace App\Http\Controllers\Article;

use App\Http\Controllers\Controller;
use App\Http\Requests\article\StoreArticleRequest;
use App\Http\Requests\article\UpdateArticleRequest;
use App\Models\Article;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ArticleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
        $articlesQuery = Article::with(['category', 'author'])->orderByDesc('created_at');

        if (! in_array(strtolower($user->role), ['admin', 'superadmin'], true)) {
            $articlesQuery->where('author_id', $user->id);
        }

        $articles = $articlesQuery->get();

        return view('back.article.index', compact('articles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('back.article.create',
            [
                'categories' => Category::where('isActive', 1)->get()
            ]
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreArticleRequest $request)
    {
        $request->validated($request->all());
    
        $image = $request->image;
    
        if ($image != null && !$image->getError()) {
            $image = $request->image->store('asset', 'public');
        }
    
        $tags = explode(',', $request->tags);  // Récupère les tags depuis la requête
    
        // Création de l'article
        $article = Article::create([
            'title' => $request->title,
            'description' => $request->description,
            'isActive' => $request->isActive,
            'isComment' => $request->isComment,
            'isSharable' => $request->isSharable,
            'image' => $image,
            'category_id' => $request->category_id,
            'author_id' => Auth::user()->id,
        ]);
    
        // Utilise syncTags pour ajouter les tags
        $article->syncTags($tags);
    
        return to_route('activite.index')->with('success', 'Activité enregistre avec succes');
    }

    /**
     * Display the specified resource.
     */
    public function show(Article $article)
    {
        return view('back.article.show', compact('article'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Article $article)
    {
        return view('back.article.create',
            [
                'article' => $article,
                'categories' => Category::where('isActive', 1)->get()
            ]
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateArticleRequest $request, Article $article)
{
    $request->validated($request->all());

    $image = $article->image;

    if ($request->hasFile('image') && $request->file('image')->isValid()) {
        if ($article->image) {
            Storage::disk('public')->delete($article->image);
        }
        $image = $request->image->store('asset', 'public');
    }

    $tags = explode(',', $request->tags);  // Récupère les tags depuis la requête

    // Mise à jour de l'article
    $article->update([
        'title' => $request->title,
        'description' => $request->description,
        'isActive' => $request->isActive,
        'isComment' => $request->isComment,
        'isSharable' => $request->isSharable,
        'image' => $image,
        'category_id' => $request->category_id,
    ]);

    // Utilise syncTags pour mettre à jour les tags
    $article->syncTags($tags);

    return to_route('activite.index')->with('success', 'Activité modifie avec succes');
}
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Article $article)
    {
        $article->delete();

        return back()->with('success', 'Activité supprime avec succes');
    }
}
