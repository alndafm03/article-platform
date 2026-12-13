@extends('layouts.app')

@section('title', 'إنشاء حساب')

@section('content')
    <div class="max-w-md mx-auto surface border rounded-xl p-6">
        <h1 class="text-2xl font-black mb-6 text-center">إنشاء حساب جديد</h1>

        <form action="{{ route('register') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label for="name" class="block text-sm font-bold mb-1">الاسم</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
                       class="w-full rounded-lg   ">
            </div>
            <div>
                <label for="email" class="block text-sm font-bold mb-1">البريد الإلكتروني</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required
                       class="w-full rounded-lg   ">
            </div>
            <div>
                <label for="password" class="block text-sm font-bold mb-1">كلمة المرور</label>
                <input id="password" type="password" name="password" required
                       class="w-full rounded-lg   ">
            </div>
            <div>
                <label for="password_confirmation" class="block text-sm font-bold mb-1">تأكيد كلمة المرور</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required
                       class="w-full rounded-lg   ">
            </div>
            <button class="w-full primary  py-2 rounded-full">إنشاء الحساب</button>
        </form>

        <p class="text-sm text-center meta mt-4">
            لديك حساب بالفعل؟ <a href="{{ route('login') }}" class="clay">تسجيل الدخول</a>
        </p>
    </div>
@endsection
