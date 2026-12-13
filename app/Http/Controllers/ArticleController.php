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
        $lead = Article::with('user')->orderByDesc('featured_at')->latest()->orderByDesc('id')->first();
        $articles = Article::with('user')->where('id', '!=', $lead?->id ?? 0)
            ->latest()->orderByDesc('id')->limit(6)->get();
        $archive = Article::with('user')->whereNotIn('id', $articles->pluck('id')->push($lead?->id ?? 0))
            ->oldest()->limit(3)->get();

        return view('home', compact('lead', 'articles', 'archive'));
    }

    public function feature(Request $request, Article $article): RedirectResponse
    {
        abort_unless($request->user()->isAdmin(), 403);
        if ($article->featured_at) {
            $article->featured_at = null;
        } else {
            Article::whereNotNull('featured_at')->update(['featured_at' => null]);
            $article->featured_at = now();
        }
        $article->save();

        return back()->with('status', 'تم تحديث اختيار المحرّر.');
    }

    // /articles - جميع المقالات + بحث
    public function index(Request $request): View
    {
        $query = Article::with('user')->withCount(['reactions', 'comments']);

        $request->validate(['q' => 'nullable|string|max:255', 'section' => ['nullable', \Illuminate\Validation\Rule::in(Article::SECTIONS)]]);
        if ($request->filled('section')) {
            $query->where('section', $request->query('section'));
        }
        if ($request->filled('q') && ($search = $request->query('q')) !== null) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%");
            });
        }

        $request->boolean('archive') ? $query->oldest() : $query->latest();
        $articles = $query->paginate(9)->withQueryString();

        return view('articles.index', compact('articles'));
    }

    public function show(Article $article): View
    {
        $article->load(['user', 'comments.user']);
        $article->loadCount('reactions');

        $related = Article::with('user')->whereKeyNot($article->id)
            ->orderByRaw('CASE WHEN section = ? THEN 0 ELSE 1 END', [$article->section])
            ->latest()->limit(2)->get();

        return view('articles.show', compact('article', 'related'));
    }

    public function create(): View
    {
        return view('articles.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'section' => ['nullable', \Illuminate\Validation\Rule::in(Article::SECTIONS)],
            'cover' => ['nullable', \Illuminate\Validation\Rule::in(array_keys(Article::COVERS))],
            'intro' => ['nullable', 'string', 'max:500'],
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
            'section' => ['nullable', \Illuminate\Validation\Rule::in(Article::SECTIONS)],
            'cover' => ['nullable', \Illuminate\Validation\Rule::in(array_keys(Article::COVERS))],
            'intro' => ['nullable', 'string', 'max:500'],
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
