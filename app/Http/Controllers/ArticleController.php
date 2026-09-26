<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ArticleController extends Controller
{
    // الصفحة الرئيسية: أحدث المقالات
    public function home(): View
    {
        $articles = Article::with('user')
            ->withCount(['reactions', 'comments'])
            ->latest()
            ->paginate(6);

        return view('home', compact('articles'));
    }

    // /articles - جميع المقالات + بحث
    public function index(Request $request): View
    {
        $query = Article::with('user')->withCount(['reactions', 'comments']);

        if ($search = $request->query('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%");
            });
        }

        $articles = $query->latest()->paginate(9)->withQueryString();

        return view('articles.index', compact('articles'));
    }

    public function show(Article $article): View
    {
        $article->load(['user', 'comments.user']);
        $article->loadCount('reactions');

        return view('articles.show', compact('article'));
    }

    public function create(): View
    {
        return view('articles.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string', 'min:20'],
        ]);

        $article = $request->user()->articles()->create($validated);

        return redirect()->route('articles.show', $article)
            ->with('status', 'تم نشر المقال بنجاح.');
    }

    public function edit(Article $article): View
    {
        $this->authorizeOwner($article);

        return view('articles.edit', compact('article'));
    }

    public function update(Request $request, Article $article): RedirectResponse
    {
        $this->authorizeOwner($article);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string', 'min:20'],
        ]);

        $article->update($validated);

        return redirect()->route('articles.show', $article)
            ->with('status', 'تم تحديث المقال.');
    }

    public function destroy(Article $article): RedirectResponse
    {
        if (! request()->user()->isAdmin()) {
            $this->authorizeOwner($article);
        }

        $article->delete();

        return redirect()->route('my-articles')
            ->with('status', 'تم حذف المقال.');
    }

    public function myArticles(Request $request): View
    {
        $articles = $request->user()->articles()
            ->withCount(['reactions', 'comments'])
            ->latest()
            ->paginate(9);

        return view('dashboard.my-articles', compact('articles'));
    }

    private function authorizeOwner(Article $article): void
    {
        if ($article->user_id !== request()->user()->id) {
            abort(403, 'لا يمكنك تعديل مقال لا تملكه.');
        }
    }
}
