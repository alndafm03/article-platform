@extends('layouts.app')

@section('title', 'تسجيل الدخول')

@section('content')
    <div class="max-w-md mx-auto bg-surface border rounded-xl p-6">
        <h1 class="text-2xl font-black mb-6 text-center">تسجيل الدخول</h1>

        <form action="{{ route('login') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-bold mb-1">البريد الإلكتروني</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                       class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <div>
                <label class="block text-sm font-bold mb-1">كلمة المرور</label>
                <input type="password" name="password" required
                       class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="remember"> تذكرني
            </label>
            <button class="w-full bg-indigo-600 text-white py-2 rounded-full">دخول</button>
        </form>

        <p class="text-sm text-center text-gray-500 mt-4">
            ليس لديك حساب؟ <a href="{{ route('register') }}" class="text-indigo-600">إنشاء حساب</a>
        </p>
    </div>
@endsection
