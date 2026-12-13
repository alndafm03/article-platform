@extends('layouts.app')

@section('title', 'تسجيل الدخول')

@section('content')
    <div class="max-w-md mx-auto surface border rounded-xl p-6">
        <h1 class="text-2xl font-black mb-6 text-center">تسجيل الدخول</h1>

        <form action="{{ route('login') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label for="email" class="block text-sm font-bold mb-1">البريد الإلكتروني</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                       class="w-full rounded-lg   ">
            </div>
            <div>
                <label for="password" class="block text-sm font-bold mb-1">كلمة المرور</label>
                <input id="password" type="password" name="password" required
                       class="w-full rounded-lg   ">
            </div>
            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="remember"> تذكرني
            </label>
            <button class="w-full primary  py-2 rounded-full">دخول</button>
        </form>

        <p class="text-sm text-center meta mt-4">
            ليس لديك حساب؟ <a href="{{ route('register') }}" class="clay">إنشاء حساب</a>
        </p>
    </div>
@endsection
