@extends('layouts.app')

@section('title', 'مقالاتي')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-black">مقالاتي</h1>
        <a href="{{ route('articles.create') }}" class="primary  px-5 py-2 rounded-full text-sm">مقال جديد</a>
    </div>

    <div class="space-y-3">
        @forelse ($articles as $article)
            <div class="surface border rounded-lg px-4 py-3 flex items-center justify-between">
                <div>
                    <a href="{{ route('articles.show', $article) }}" class="font-bold clay">{{ $article->title }}</a>
                    <div class="text-xs meta">
                        {{ $article->digits($article->created_at->format('Y/m/d')) }} · إعجاب {{ $article->reactions_count }} · تعليقات {{ $article->comments_count }}
                    </div>
                </div>
                <div class="flex items-center gap-3 text-sm">
                    <a href="{{ route('articles.edit', $article) }}" class="clay">تعديل</a>
                    <form action="{{ route('articles.destroy', $article) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من حذف المقال؟')">
                        @csrf @method('DELETE')
                        <button class="clay">حذف</button>
                    </form>
                </div>
            </div>
        @empty
            <p class="meta">لم تنشر أي مقال بعد.</p>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $articles->links('components.pages') }}
    </div>
@endsection
