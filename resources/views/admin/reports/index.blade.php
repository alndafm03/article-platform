@extends('layouts.app')

@section('title', 'البلاغات')

@section('content')
    <h1 class="text-2xl font-black mb-6">البلاغات</h1>

    <div class="space-y-4">
        @forelse ($reports as $report)
            <div class="bg-surface border rounded-xl p-5">
                <div class="flex items-center justify-between mb-3">
                    <span class="font-bold">بلاغ #{{ $report->id }}</span>
                    <span @class([
                        'text-xs px-2 py-0.5 rounded-full',
                        'bg-yellow-50 text-yellow-700' => $report->status === 'pending',
                        'bg-green-50 text-green-700' => $report->status === 'reviewed',
                        'bg-gray-100 text-gray-500' => $report->status === 'dismissed',
                    ])>
                        {{ ['pending' => 'قيد الانتظار', 'reviewed' => 'تمت المراجعة', 'dismissed' => 'تم التجاهل'][$report->status] }}
                    </span>
                </div>

                @if($report->article)
                    <p class="text-sm mb-1"><span class="text-gray-500">المقال:</span> {{ $report->article->title }}</p>
                    <p class="text-sm mb-1"><span class="text-gray-500">الكاتب:</span> {{ $report->article->user->name }}</p>
                @else
                    <p class="text-sm mb-1 text-gray-400">تم حذف المقال بالفعل.</p>
                @endif
                <p class="text-sm mb-1"><span class="text-gray-500">المبلّغ:</span> {{ $report->user->name }}</p>
                <p class="text-sm mb-3"><span class="text-gray-500">السبب:</span> {{ $report->reasonLabel() }}</p>

                @if($report->status === 'pending')
                    <div class="flex items-center gap-3 text-sm">
                        @if($report->article)
                            <a href="{{ route('articles.show', $report->article) }}" class="text-indigo-600">عرض المقال</a>
                            <form action="{{ route('admin.reports.delete-article', $report) }}" method="POST" onsubmit="return confirm('حذف المقال المخالف؟')">
                                @csrf
                                <button class="text-red-600">حذف المقال</button>
                            </form>
                        @endif
                        <form action="{{ route('admin.reports.dismiss', $report) }}" method="POST">
                            @csrf
                            <button class="text-gray-500">تجاهل البلاغ</button>
                        </form>
                    </div>
                @endif
            </div>
        @empty
            <p class="text-gray-500">لا توجد بلاغات.</p>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $reports->links() }}
    </div>
@endsection
