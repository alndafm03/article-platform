@extends('layouts.app')

@section('title', 'اكتشف أفكارًا جديدة')

@section('content')
    <div class="text-center mb-10">
        <h1 class="text-3xl md:text-4xl font-black mb-2">اكتشف أفكارًا جديدة</h1>
        <p class="text-gray-500">مساحة مباشرة بين الكاتب والقارئ، بدون وسيط.</p>
        @guest
            <a href="{{ route('register') }}" class="inline-block mt-4 bg-indigo-600 text-white px-6 py-2 rounded-full hover:bg-indigo-700">
                انضم إلينا وابدأ الكتابة
            </a>
        @endguest
    </div>

    <div class="grid md:grid-cols-2 gap-5">
        @forelse ($articles as $article)
            <x-article-card :article="$article" />
        @empty
            <p class="text-gray-500 col-span-2 text-center py-10">لا توجد مقالات منشورة بعد.</p>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $articles->links() }}
    </div>
@endsection
