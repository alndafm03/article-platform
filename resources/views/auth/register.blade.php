@extends('layouts.app')

@section('title', 'إنشاء حساب')

@section('content')
    <div class="max-w-md mx-auto bg-surface border rounded-xl p-6">
        <h1 class="text-2xl font-black mb-6 text-center">إنشاء حساب جديد</h1>

        <form action="{{ route('register') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-bold mb-1">الاسم</label>
                <input type="text" name="name" value="{{ old('name') }}" required autofocus
                       class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <div>
                <label class="block text-sm font-bold mb-1">البريد الإلكتروني</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                       class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <div>
                <label class="block text-sm font-bold mb-1">كلمة المرور</label>
                <input type="password" name="password" required
                       class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <div>
                <label class="block text-sm font-bold mb-1">تأكيد كلمة المرور</label>
                <input type="password" name="password_confirmation" required
                       class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <button class="w-full bg-indigo-600 text-white py-2 rounded-full">إنشاء الحساب</button>
        </form>

        <p class="text-sm text-center text-gray-500 mt-4">
            لديك حساب بالفعل؟ <a href="{{ route('login') }}" class="text-indigo-600">تسجيل الدخول</a>
        </p>
    </div>
@endsection
