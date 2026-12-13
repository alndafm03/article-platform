@extends('layouts.app')

@section('title', 'تعديل بيانات الحساب')

@section('content')
    <div class="max-w-md mx-auto surface border rounded-xl p-6">
        <h1 class="text-2xl font-black mb-6">تعديل بيانات الحساب</h1>

        <form action="{{ route('profile.update') }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label for="name" class="block text-sm font-bold mb-1">الاسم</label>
                <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required
                       class="w-full rounded-lg   ">
            </div>
            <div>
                <label for="email" class="block text-sm font-bold mb-1">البريد الإلكتروني</label>
                <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required
                       class="w-full rounded-lg   ">
            </div>
            <div>
                <label for="bio" class="block text-sm font-bold mb-1">نبذة عنك</label>
                <textarea id="bio" name="bio" rows="3" class="w-full rounded-lg   ">{{ old('bio', $user->bio) }}</textarea>
            </div>
            <div>
                <label for="password" class="block text-sm font-bold mb-1">كلمة مرور جديدة (اختياري)</label>
                <input id="password" type="password" name="password"
                       class="w-full rounded-lg   ">
            </div>
            <div>
                <label for="password_confirmation" class="block text-sm font-bold mb-1">تأكيد كلمة المرور</label>
                <input id="password_confirmation" type="password" name="password_confirmation"
                       class="w-full rounded-lg   ">
            </div>
            <button class="w-full primary  py-2 rounded-full">حفظ التغييرات</button>
        </form>
    </div>
@endsection
