@extends('layouts.app')

@section('title', $article->title)

@section('content')
    <article class="bg-surface border rounded-xl p-6 md:p-8">
        <h1 class="text-2xl md:text-3xl font-black mb-3">{{ $article->title }}</h1>

        <div class="flex items-center justify-between mb-6 pb-4 border-b">
            <a href="{{ route('profile.show', $article->user) }}" class="flex items-center gap-2 text-sm">
                <span class="w-9 h-9 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center font-bold">
                    {{ mb_substr($article->user->name, 0, 1) }}
                </span>
                <span>
                    <span class="font-bold block">{{ $article->user->name }}</span>
                    <span class="text-gray-400">{{ $article->created_at->format('Y/m/d') }}</span>
                </span>
            </a>

            @auth
                @if(auth()->id() !== $article->user_id)
                    <form action="{{ route('follow.toggle', $article->user) }}" method="POST">
                        @csrf
                        <button class="text-sm px-4 py-1.5 rounded-full border {{ auth()->user()->isFollowing($article->user) ? 'bg-gray-100 border-gray-300 text-gray-600' : 'bg-indigo-600 border-indigo-600 text-white' }}">
                            {{ auth()->user()->isFollowing($article->user) ? 'إلغاء المتابعة' : 'متابعة' }}
                        </button>
                    </form>
                @endif
            @endauth
        </div>

        <div class="prose max-w-none whitespace-pre-line text-gray-800 leading-relaxed mb-6">
            {{ $article->content }}
        </div>

        <div class="flex items-center justify-between pt-4 border-t">
            <div class="flex items-center gap-3">
                @auth
                    <form action="{{ route('reactions.toggle', $article) }}" method="POST">
                        @csrf
                        <button class="flex items-center gap-1 px-4 py-1.5 rounded-full border text-sm {{ $article->isReactedBy(auth()->user()) ? 'bg-red-50 border-red-300 text-red-600' : 'border-gray-300 text-gray-600' }}">
                            ❤️ {{ $article->reactions_count }}
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="flex items-center gap-1 px-4 py-1.5 rounded-full border border-gray-300 text-sm text-gray-600">
                        ❤️ {{ $article->reactions_count }}
                    </a>
                @endauth
                <span class="text-sm text-gray-500">💬 {{ $article->comments->count() }}</span>
            </div>

            <div class="flex items-center gap-3 text-sm">
                @auth
                    @if(auth()->id() === $article->user_id)
                        <a href="{{ route('articles.edit', $article) }}" class="text-indigo-600">تعديل</a>
                        <form action="{{ route('articles.destroy', $article) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من حذف المقال؟')">
                            @csrf @method('DELETE')
                            <button class="text-red-600">حذف</button>
                        </form>
                    @else
                        <details class="relative">
                            <summary class="cursor-pointer text-gray-500 list-none">•••</summary>
                            <div class="absolute left-0 mt-2 bg-surface border rounded-lg shadow-lg p-4 w-64 z-10">
                                <form action="{{ route('reports.store', $article) }}" method="POST">
                                    @csrf
                                    <p class="font-bold mb-2">سبب البلاغ:</p>
                                    @foreach(\App\Models\Report::REASONS as $key => $label)
                                        <label class="flex items-center gap-2 mb-1 text-gray-700">
                                            <input type="radio" name="reason" value="{{ $key }}" required> {{ $label }}
                                        </label>
                                    @endforeach
                                    <button class="mt-2 w-full bg-red-600 text-white rounded-lg py-1.5">إرسال البلاغ</button>
                                </form>
                            </div>
                        </details>
                    @endif
                @endauth
            </div>
        </div>
    </article>

    <section class="mt-8">
        <h2 class="font-bold text-lg mb-4">التعليقات ({{ $article->comments->count() }})</h2>

        @auth
            <form action="{{ route('comments.store', $article) }}" method="POST" class="mb-6">
                @csrf
                <textarea name="content" rows="3" required placeholder="أضف تعليقك..."
                          class="w-full rounded-lg border-gray-300 text-sm focus:ring-indigo-500 focus:border-indigo-500"></textarea>
                <button class="mt-2 bg-indigo-600 text-white px-5 py-1.5 rounded-full text-sm">إرسال</button>
            </form>
        @else
            <p class="text-sm text-gray-500 mb-6"><a href="{{ route('login') }}" class="text-indigo-600">سجّل الدخول</a> لإضافة تعليق.</p>
        @endauth

        <div class="space-y-4">
            @forelse ($article->comments as $comment)
                <div class="bg-surface border rounded-lg p-4">
                    <div class="flex items-center justify-between mb-1">
                        <span class="font-bold text-sm">{{ $comment->user->name }}</span>
                        <span class="text-xs text-gray-400">{{ $comment->created_at->diffForHumans() }}</span>
                    </div>
                    <p class="text-sm text-gray-700">{{ $comment->content }}</p>

                    @auth
                        @if(auth()->id() === $comment->user_id || auth()->user()->isAdmin())
                            <form action="{{ route('comments.destroy', $comment) }}" method="POST" class="mt-2" onsubmit="return confirm('حذف التعليق؟')">
                                @csrf @method('DELETE')
                                <button class="text-xs text-red-600">حذف</button>
                            </form>
                        @endif
                    @endauth
                </div>
            @empty
                <p class="text-sm text-gray-400">لا توجد تعليقات بعد. كن أول من يعلّق.</p>
            @endforelse
        </div>
    </section>
@endsection
