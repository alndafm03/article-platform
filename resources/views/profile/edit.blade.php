@extends('layouts.app')

@section('title', 'تعديل بيانات الحساب')

@section('content')
    <div class="max-w-md mx-auto bg-surface border rounded-xl p-6">
        <h1 class="text-2xl font-black mb-6">تعديل بيانات الحساب</h1>

        <form action="{{ route('profile.update') }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-sm font-bold mb-1">الاسم</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                       class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <div>
                <label class="block text-sm font-bold mb-1">البريد الإلكتروني</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                       class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <div>
                <label class="block text-sm font-bold mb-1">نبذة عنك</label>
                <textarea name="bio" rows="3" class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">{{ old('bio', $user->bio) }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-bold mb-1">كلمة مرور جديدة (اختياري)</label>
                <input type="password" name="password"
                       class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <div>
                <label class="block text-sm font-bold mb-1">تأكيد كلمة المرور</label>
                <input type="password" name="password_confirmation"
                       class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <button class="w-full bg-indigo-600 text-white py-2 rounded-full">حفظ التغييرات</button>
        </form>
    </div>
@endsection
