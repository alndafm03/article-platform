@extends('layouts.app')

@section('title', $user->name)

@section('content')
    <div class="surface border rounded-xl p-6 mb-8 flex items-center justify-between">
        <div class="flex items-center gap-4">
            <span class="w-16 h-16 rounded-full surface clay flex items-center justify-center text-2xl font-bold">
                {{ mb_substr($user->name, 0, 1) }}
            </span>
            <div>
                <h1 class="text-xl font-black">{{ $user->name }}</h1>
                @if($user->bio)
                    <p class="text-sm meta">{{ $user->bio }}</p>
                @endif
                <p class="text-xs meta mt-1">
                    {{ $user->followers()->count() }} متابع · {{ $user->articles()->count() }} مقال
                </p>
            </div>
        </div>

        @auth
            @if(auth()->id() !== $user->id)
                <form action="{{ route('follow.toggle', $user) }}" method="POST">
                    @csrf
                    <button class="text-sm px-4 py-1.5 rounded-full border {{ auth()->user()->isFollowing($user) ? 'surface  meta' : 'primary  ' }}">
                        {{ auth()->user()->isFollowing($user) ? 'إلغاء المتابعة' : 'متابعة' }}
                    </button>
                </form>
            @endif
        @endauth
    </div>

    <h2 class="font-bold text-lg mb-4">مقالات {{ $user->name }}</h2>
    <div class="cards">
        @forelse ($articles as $article)
            <x-article-card :article="$article" />
        @empty
            <p class="meta full text-center py-10">لم ينشر هذا الكاتب أي مقال بعد.</p>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $articles->links('components.pages') }}
    </div>
@endsection
