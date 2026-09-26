@extends('layouts.app')

@section('title', 'من أتابع')

@section('content')
    <h1 class="text-2xl font-black mb-6">الكتّاب الذين أتابعهم</h1>

    <div class="flex flex-wrap gap-3 mb-8">
        @forelse ($authors as $author)
            <a href="{{ route('profile.show', $author) }}" class="bg-surface border rounded-full px-4 py-2 text-sm flex items-center gap-2">
                <span class="w-6 h-6 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center text-xs font-bold">
                    {{ mb_substr($author->name, 0, 1) }}
                </span>
                {{ $author->name }} <span class="text-gray-400">({{ $author->articles_count }})</span>
            </a>
        @empty
            <p class="text-gray-500">أنت لا تتابع أي كاتب بعد.</p>
        @endforelse
    </div>

    <h2 class="font-bold text-lg mb-4">أحدث المقالات</h2>
    <div class="grid md:grid-cols-2 gap-5">
        @forelse ($latestArticles as $article)
            <x-article-card :article="$article" />
        @empty
            <p class="text-gray-500 col-span-2">لا توجد مقالات جديدة من الكتّاب الذين تتابعهم.</p>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $latestArticles->links() }}
    </div>
@endsection
