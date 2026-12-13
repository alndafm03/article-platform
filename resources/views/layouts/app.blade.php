<!doctype html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>@yield('title') | محبر</title>
<link rel="icon" href="{{ asset('mihbar/icon.svg') }}">
<link rel="apple-touch-icon" href="{{ asset('mihbar/icon-180.png') }}">
@stack('head')
<script>try{const t=localStorage.getItem('mihbar.theme');if(['dark','light'].includes(t))document.documentElement.dataset.theme=t}catch{}</script>
@if(file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
@vite(['resources/css/app.css','resources/js/app.js'])
@else
<link rel="stylesheet"  href="{{ asset('mihbar/site.css') }}">
<script defer src="{{ asset('mihbar/site.js') }}"></script>
@endif
</head>
<body>
<a class="skip" href="#main">انتقل إلى المحتوى</a>
<header>
 <div class="wrap bar">
    <a class="brand" href="{{ route('home') }}"><x-brand/></a>
    <details class="sections">
        <summary><x-icon name="menu"/> الأقسام</summary>
        <nav aria-label="الأقسام">
            <a href="{{ route('articles.index') }}">أحدث المقالات</a>
            @foreach(\App\Models\Article::SECTIONS as $section)
                <a href="{{ route('articles.index', ['section'=>$section]) }}" @if(request('section') === $section) aria-current="page" @endif>{{ $section }}</a>
            @endforeach
        </nav>
    </details>
    <div class="tools">
        <button id="find" aria-label="البحث" aria-controls="search" aria-expanded="false"><x-icon name="search"/></button>
        <a href="{{ route('saved') }}" aria-label="المحفوظات" title="المحفوظات"><x-icon name="saved"/></a>
        <button id="theme" aria-label="تبديل المظهر" title="تبديل المظهر"><x-icon name="theme"/></button>
        <details>
            <summary aria-label="الحساب"><x-icon name="user"/></summary>
            <nav aria-label="الحساب">
            @auth
                <a href="{{ route('dashboard') }}">لوحتي</a>
                <a href="{{ route('articles.create') }}">اكتب مقالًا</a>
                <a href="{{ route('my-articles') }}">مقالاتي</a>
                <a href="{{ route('following') }}">من أتابع</a>
                <a href="{{ route('profile.edit') }}">تعديل الحساب</a>
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}">الإدارة</a>
                @endif
                <form action="{{ route('logout') }}" method="POST">@csrf <button>تسجيل الخروج</button></form>
            @else
                <a href="{{ route('login') }}">تسجيل الدخول</a>
                <a href="{{ route('register') }}">إنشاء حساب</a>
            @endauth
            </nav>
        </details>
    </div>
 </div>
 <form hidden class="wrap" role="search" id="search" action="{{ route('articles.index') }}">
    <input type="search" name="q" value="{{ request()->string('q') }}" placeholder="عمّ تحب أن تقرأ؟" aria-label="كلمات البحث" maxlength="255">
    <button class="primary">بحث</button>
 </form>
</header>
<main id="main" class="wrap">
    @if(session('status'))
        <p role="status">{{ session('status') }}</p>
    @endif
    @if($errors->any())
        <ul role="alert">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    @endif
    @yield('content')
</main>
<footer><div class="wrap row"><a class="brand" href="{{ route('home') }}"><x-brand/></a> لكلّ فضولٍ صفحة. <a class="push" href="{{ route('articles.index',['archive'=>1]) }}">الأرشيف</a></div></footer>
</body>
</html>
