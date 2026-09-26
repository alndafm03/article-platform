@extends('layouts.app')

@section('title', 'مقالاتي')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-black">مقالاتي</h1>
        <a href="{{ route('articles.create') }}" class="bg-indigo-600 text-white px-5 py-2 rounded-full text-sm">مقال جديد</a>
    </div>

    <div class="space-y-3">
        @forelse ($articles as $article)
            <div class="bg-surface border rounded-lg px-4 py-3 flex items-center justify-between">
                <div>
                    <a href="{{ route('articles.show', $article) }}" class="font-bold hover:text-indigo-600">{{ $article->title }}</a>
                    <div class="text-xs text-gray-400">
                        {{ $article->created_at->format('Y/m/d') }} · ❤️ {{ $article->reactions_count }} · 💬 {{ $article->comments_count }}
                    </div>
                </div>
                <div class="flex items-center gap-3 text-sm">
                    <a href="{{ route('articles.edit', $article) }}" class="text-indigo-600">تعديل</a>
                    <form action="{{ route('articles.destroy', $article) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من حذف المقال؟')">
                        @csrf @method('DELETE')
                        <button class="text-red-600">حذف</button>
                    </form>
                </div>
            </div>
        @empty
            <p class="text-gray-500">لم تنشر أي مقال بعد.</p>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $articles->links() }}
    </div>
@endsection
