<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'حبر وفكر')</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Kufi+Arabic:wght@400;500;700;900&family=Noto+Sans+Arabic:wght@400;500;600;700&display=swap" rel="stylesheet">

    {{-- منع وميض الوضع الفاتح قبل تطبيق تفضيل المستخدم المحفوظ --}}
    <script>
        (function () {
            var stored = localStorage.getItem('theme');
            var prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            if (stored === 'dark' || (!stored && prefersDark)) {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>

    <style>
        :root {
            --color-primary: #172033;
            --color-primary-hover: #25324A;
            --color-accent: #C89B5B;
            --color-accent-tint: #F3E9D8;

            --color-background: #FAF8F3;
            --color-surface: #FFFFFF;

            --color-text: #20242B;
            --color-text-secondary: #687080;
            --color-text-faint: #9AA3B2;

            --color-border: #E6E3DD;
            --color-border-light: #F0EEE8;

            --color-success: #3D8067;
            --color-success-tint: #E3F1EA;

            --color-danger: #C65B5B;
            --color-danger-hover: #B14A4A;
            --color-danger-tint: #FBEAEA;
        }

        html.dark {
            --color-primary: #D6B277;
            --color-primary-hover: #C9A366;
            --color-accent: #D6B277;
            --color-accent-tint: #2A2418;

            --color-background: #10141C;
            --color-surface: #171D27;

            --color-text: #E9E7E2;
            --color-text-secondary: #9AA3B2;
            --color-text-faint: #7C8494;

            --color-border: #29313D;
            --color-border-light: #1D2430;

            --color-success: #4FAE84;
            --color-success-tint: #16241D;

            --color-danger: #E07575;
            --color-danger-hover: #C96666;
            --color-danger-tint: #2B1919;
        }

        body {
            font-family: 'Noto Sans Arabic', ui-sans-serif, system-ui, sans-serif;
            background-color: var(--color-background);
            color: var(--color-text);
            transition: background-color .2s ease, color .2s ease;
        }

        h1, h2, h3, .font-black, .font-heading {
            font-family: 'Noto Kufi Arabic', 'Noto Sans Arabic', sans-serif;
        }

        ::selection { background: var(--color-accent-tint); color: var(--color-primary); }
    </style>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Noto Sans Arabic', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                        heading: ['Noto Kufi Arabic', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        indigo: {
                            50: 'var(--color-accent-tint)',
                            100: 'var(--color-accent-tint)',
                            500: 'var(--color-accent)',
                            600: 'var(--color-primary)',
                            700: 'var(--color-primary-hover)',
                        },
                        gray: {
                            50: 'var(--color-background)',
                            100: 'var(--color-border-light)',
                            300: 'var(--color-border)',
                            400: 'var(--color-text-faint)',
                            500: 'var(--color-text-secondary)',
                            600: 'var(--color-text-secondary)',
                            700: 'var(--color-text)',
                            800: 'var(--color-text)',
                            900: 'var(--color-text)',
                        },
                        red: {
                            50: 'var(--color-danger-tint)',
                            100: 'var(--color-danger-tint)',
                            200: 'var(--color-danger-tint)',
                            300: 'var(--color-danger-tint)',
                            600: 'var(--color-danger)',
                            700: 'var(--color-danger-hover)',
                        },
                        green: {
                            50: 'var(--color-success-tint)',
                            200: 'var(--color-success-tint)',
                            700: 'var(--color-success)',
                        },
                        surface: 'var(--color-surface)',
                        accent: 'var(--color-accent)',
                    },
                },
            },
        };

        function toggleTheme() {
            document.documentElement.classList.toggle('dark');
            localStorage.setItem('theme', document.documentElement.classList.contains('dark') ? 'dark' : 'light');
        }
    </script>
</head>
<body class="bg-gray-50 text-gray-900 min-h-screen flex flex-col">

    <nav class="bg-surface border-b sticky top-0 z-10">
        <div class="max-w-5xl mx-auto px-4 py-3 flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="text-xl font-black text-indigo-600">حبر وفكر</a>

            <form action="{{ route('articles.index') }}" method="GET" class="flex-1 max-w-sm">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="ابحث عن مقال..."
                       class="w-full rounded-full border-gray-300 text-sm px-4 py-1.5 focus:ring-indigo-500 focus:border-indigo-500">
            </form>

            <div class="flex items-center gap-3 text-sm">
                <a href="{{ route('articles.index') }}" class="text-gray-600 hover:text-indigo-600">المقالات</a>
                @auth
                    <a href="{{ route('articles.create') }}" class="text-gray-600 hover:text-indigo-600">اكتب مقالًا</a>
                    <a href="{{ route('dashboard') }}" class="text-gray-600 hover:text-indigo-600">لوحتي</a>
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="text-red-600 hover:text-red-700 font-bold">الإدارة</a>
                    @endif
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="text-gray-600 hover:text-indigo-600">خروج</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-gray-600 hover:text-indigo-600">دخول</a>
                    <a href="{{ route('register') }}" class="bg-indigo-600 text-white px-4 py-1.5 rounded-full hover:bg-indigo-700">إنشاء حساب</a>
                @endauth

                <button onclick="toggleTheme()" type="button" title="تبديل الوضع الداكن"
                        class="text-gray-600 hover:text-indigo-600 text-base leading-none">
                    🌙
                </button>
            </div>
        </div>
    </nav>

    <main class="flex-1 max-w-5xl mx-auto w-full px-4 py-8">
        @if (session('status'))
            <div class="mb-4 bg-green-50 border border-green-200 text-green-700 text-sm rounded-lg px-4 py-3">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-4 bg-red-50 border border-red-200 text-red-700 text-sm rounded-lg px-4 py-3">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="text-center text-xs text-gray-400 py-6">
        حبر وفكر &copy; {{ date('Y') }}
    </footer>
</body>
</html>
