@extends('layouts.app')

@section('title', 'لوحتي')

@section('content')
    <h1 class="text-2xl font-black mb-6">أهلًا، {{ auth()->user()->name }}</h1>

    <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-8">
        <div class="surface border rounded-xl p-4 text-center">
            <div class="text-2xl font-black clay">{{ $stats['articles'] }}</div>
            <div class="text-xs meta mt-1">مقالاتي</div>
        </div>
        <div class="surface border rounded-xl p-4 text-center">
            <div class="text-2xl font-black clay">{{ $stats['reactions_received'] }}</div>
            <div class="text-xs meta mt-1">إعجابات</div>
        </div>
        <div class="surface border rounded-xl p-4 text-center">
            <div class="text-2xl font-black clay">{{ $stats['comments_received'] }}</div>
            <div class="text-xs meta mt-1">تعليقات</div>
        </div>
        <div class="surface border rounded-xl p-4 text-center">
            <div class="text-2xl font-black clay">{{ $stats['followers'] }}</div>
            <div class="text-xs meta mt-1">متابعون</div>
        </div>
        <div class="surface border rounded-xl p-4 text-center">
            <div class="text-2xl font-black clay">{{ $stats['following'] }}</div>
            <div class="text-xs meta mt-1">أتابعهم</div>
        </div>
    </div>

    <div class="flex gap-3 mb-8">
        <a href="{{ route('articles.create') }}" class="primary  px-5 py-2 rounded-full text-sm">كتابة مقال جديد</a>
        <a href="{{ route('my-articles') }}" class="border px-5 py-2 rounded-full text-sm">كل مقالاتي</a>
        <a href="{{ route('following') }}" class="border px-5 py-2 rounded-full text-sm">من أتابع</a>
    </div>

    <h2 class="font-bold text-lg mb-4">أحدث مقالاتي</h2>
    <div class="space-y-3">
        @forelse ($recentArticles as $article)
            <a href="{{ route('articles.show', $article) }}" class="block surface border rounded-lg px-4 py-3 ">
                <div class="font-bold">{{ $article->title }}</div>
                <div class="text-xs meta">{{ $article->digits($article->created_at->locale('ar')->diffForHumans()) }}</div>
            </a>
        @empty
            <p class="meta">لم تنشر أي مقال بعد.</p>
        @endforelse
    </div>
@endsection
