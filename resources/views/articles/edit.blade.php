@extends('layouts.app')

@section('title', 'تعديل المقال')

@section('content')
    <h1 class="text-2xl font-black mb-6">تعديل المقال</h1>

    <form action="{{ route('articles.update', $article) }}" method="POST" class="bg-surface border rounded-xl p-6 space-y-4">
        @csrf
        @method('PUT')
        <div>
            <label class="block text-sm font-bold mb-1">العنوان</label>
            <input type="text" name="title" value="{{ old('title', $article->title) }}" required
                   class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
        </div>
        <div>
            <label class="block text-sm font-bold mb-1">المحتوى</label>
            <textarea name="content" rows="12" required
                      class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">{{ old('content', $article->content) }}</textarea>
        </div>
        <button class="bg-indigo-600 text-white px-6 py-2 rounded-full">حفظ التعديلات</button>
    </form>
@endsection
