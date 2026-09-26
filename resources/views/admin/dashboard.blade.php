@extends('layouts.app')

@section('title', 'لوحة الإدارة')

@section('content')
    <h1 class="text-2xl font-black mb-6">لوحة الإدارة</h1>

    <div class="grid grid-cols-3 gap-4 mb-8">
        <div class="bg-surface border rounded-xl p-4 text-center">
            <div class="text-2xl font-black text-indigo-600">{{ $stats['users'] }}</div>
            <div class="text-xs text-gray-500 mt-1">المستخدمون</div>
        </div>
        <div class="bg-surface border rounded-xl p-4 text-center">
            <div class="text-2xl font-black text-indigo-600">{{ $stats['articles'] }}</div>
            <div class="text-xs text-gray-500 mt-1">المقالات</div>
        </div>
        <a href="{{ route('admin.reports.index') }}" class="bg-surface border rounded-xl p-4 text-center hover:shadow-sm">
            <div class="text-2xl font-black text-red-600">{{ $stats['pending_reports'] }}</div>
            <div class="text-xs text-gray-500 mt-1">بلاغات معلّقة</div>
        </a>
    </div>

    <h2 class="font-bold text-lg mb-4">إدارة المستخدمين</h2>
    <div class="bg-surface border rounded-xl divide-y">
        @foreach ($users as $user)
            <div class="flex items-center justify-between px-4 py-3">
                <div>
                    <span class="font-bold">{{ $user->name }}</span>
                    <span class="text-xs text-gray-400">({{ $user->email }}) · {{ $user->articles_count }} مقال</span>
                    @if($user->isAdmin())
                        <span class="text-xs bg-red-50 text-red-600 px-2 py-0.5 rounded-full">مدير</span>
                    @endif
                </div>
                <div class="flex items-center gap-3 text-sm">
                    <form action="{{ route('admin.users.toggle-admin', $user) }}" method="POST">
                        @csrf
                        <button class="text-indigo-600">{{ $user->isAdmin() ? 'إزالة صلاحية المدير' : 'ترقية إلى مدير' }}</button>
                    </form>
                    <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('حذف هذا المستخدم؟')">
                        @csrf @method('DELETE')
                        <button class="text-red-600">حذف</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-8">
        {{ $users->links() }}
    </div>
@endsection
