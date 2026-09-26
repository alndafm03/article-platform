@extends('layouts.app')

@section('title', 'كتابة مقال')

@section('content')
    <h1 class="text-2xl font-black mb-6">كتابة مقال جديد</h1>

    <form action="{{ route('articles.store') }}" method="POST" class="bg-surface border rounded-xl p-6 space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-bold mb-1">العنوان</label>
            <input type="text" name="title" value="{{ old('title') }}" required
                   class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
        </div>
        <div>
            <label class="block text-sm font-bold mb-1">المحتوى</label>
            <textarea name="content" rows="12" required
                      class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">{{ old('content') }}</textarea>
        </div>
        <button class="bg-indigo-600 text-white px-6 py-2 rounded-full">نشر المقال</button>
    </form>
@endsection
