@props(['article'])

<a href="{{ route('articles.show', $article) }}" class="block bg-surface border rounded-xl p-5 hover:shadow-md transition">
    <h3 class="text-lg font-bold text-gray-900 mb-1">{{ $article->title }}</h3>
    <div class="text-xs text-gray-500 mb-2">
        {{ $article->user->name }} · {{ $article->created_at->format('Y/m/d') }}
    </div>
    <p class="text-sm text-gray-600 mb-3">{{ $article->excerpt() }}</p>
    <div class="flex items-center gap-4 text-sm text-gray-500">
        <span>❤️ {{ $article->reactions_count }}</span>
        <span>💬 {{ $article->comments_count }}</span>
    </div>
</a>
