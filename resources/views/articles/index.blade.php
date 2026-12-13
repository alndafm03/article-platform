@extends('layouts.app')

@section('title', 'جميع المقالات')

@section('content')
    <h1 class="text-2xl font-black mb-6">
        @if(request('q'))
            نتائج البحث عن: "{{ request('q') }}"
        @else
            {{ request('section') ?: (request()->boolean('archive') ? 'من الأرشيف' : 'جميع المقالات') }}
        @endif
    </h1>

    <div class="cards">
        @forelse ($articles as $article)
            <x-article-card :article="$article" />
        @empty
            <p class="meta full text-center py-10">لم نجد مقالات بهذه الكلمات. جرّب كلمة أقصر.</p>
        @endforelse
    </div>

    @if($articles->count() && !$articles->hasMorePages() && !request()->boolean('archive'))
        <p class="mt-8 meta">وصلت إلى آخر المقالات. <a href="{{ route('articles.index',['archive'=>1]) }}">تصفّح الأرشيف</a></p>
    @endif
    <div class="mt-8">
        {{ $articles->links('components.pages') }}
    </div>
@endsection
