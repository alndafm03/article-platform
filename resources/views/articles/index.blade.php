@extends('layouts.app')

@section('title', 'جميع المقالات')

@section('content')
    <h1 class="text-2xl font-black mb-6">
        @if(request('q'))
            نتائج البحث عن: "{{ request('q') }}"
        @else
            جميع المقالات
        @endif
    </h1>

    <div class="grid md:grid-cols-3 gap-5">
        @forelse ($articles as $article)
            <x-article-card :article="$article" />
        @empty
            <p class="text-gray-500 col-span-3 text-center py-10">لا توجد نتائج.</p>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $articles->links() }}
    </div>
@endsection
