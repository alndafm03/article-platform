@extends('layouts.app')

@section('title', $user->name)

@section('content')
    <div class="bg-surface border rounded-xl p-6 mb-8 flex items-center justify-between">
        <div class="flex items-center gap-4">
            <span class="w-16 h-16 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center text-2xl font-bold">
                {{ mb_substr($user->name, 0, 1) }}
            </span>
            <div>
                <h1 class="text-xl font-black">{{ $user->name }}</h1>
                @if($user->bio)
                    <p class="text-sm text-gray-500">{{ $user->bio }}</p>
                @endif
                <p class="text-xs text-gray-400 mt-1">
                    {{ $user->followers()->count() }} متابع · {{ $user->articles()->count() }} مقال
                </p>
            </div>
        </div>

        @auth
            @if(auth()->id() !== $user->id)
                <form action="{{ route('follow.toggle', $user) }}" method="POST">
                    @csrf
                    <button class="text-sm px-4 py-1.5 rounded-full border {{ auth()->user()->isFollowing($user) ? 'bg-gray-100 border-gray-300 text-gray-600' : 'bg-indigo-600 border-indigo-600 text-white' }}">
                        {{ auth()->user()->isFollowing($user) ? 'إلغاء المتابعة' : 'متابعة' }}
                    </button>
                </form>
            @endif
        @endauth
    </div>

    <h2 class="font-bold text-lg mb-4">مقالات {{ $user->name }}</h2>
    <div class="grid md:grid-cols-2 gap-5">
        @forelse ($articles as $article)
            <x-article-card :article="$article" />
        @empty
            <p class="text-gray-500 col-span-2 text-center py-10">لم ينشر هذا الكاتب أي مقال بعد.</p>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $articles->links() }}
    </div>
@endsection
