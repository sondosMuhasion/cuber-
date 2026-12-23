{{-- ============================================================
     الصفحة الأم (parent): تحتوي الأجزاء الثابتة المشتركة بين كل الصفحات
     (رأس الصفحة + الأيقونات + شريط التنقل + التذييل + التوست + السكربتات)

     - @yield('title')   : عنوان الصفحة، تضعه كل صفحة عبر @section('title', '...')
     - @yield('content') : محتوى الصفحة، تضعه كل صفحة عبر @section('content') ... @endsection

     كل صفحة داخلية تبدأ بـ: @extends('parent')
     ============================================================ --}}
<!DOCTYPE html>
<html lang="ar" dir="rtl" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'الرئيسية') · {{ config('injaz.name') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    {{-- تحديد المظهر مبكراً قبل رسم الصفحة لتجنب وميض الألوان --}}
    <script>
        (function () {
            try {
                var t = localStorage.getItem('injaz-theme');
                if (t === 'dark' || t === 'light') { document.documentElement.setAttribute('data-theme', t); }
            } catch (e) {}
        })();
    </script>
    {{-- تحميل مسبق لخط اسم المنصة (خط الرقعة) --}}
    <link rel="preload" href="{{ asset('fonts/aref-ruqaa-700-arabic.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="{{ asset('css/injaz.css') }}">
    @stack('head')
</head>
<body>
    {{-- الأيقونات (SVG Symbols) --}}
    @include('partials.icons')

    {{-- شريط التنقل الموحّد: الشريط العلوي (الشعار + الإشعارات + الحساب) + روابط الأقسام حسب الدور --}}
    @include('partials.navbar')

    {{-- محتوى الصفحة الحالية --}}
    <main class="container page">
        @yield('content')
    </main>

    {{-- تذييل الصفحة --}}
    @include('partials.footer')

    {{-- الإشعار المنبثق (Toast): يعرض رسائل النجاح أو الخطأ القادمة من الخادم --}}
    <div id="toast" class="toast" role="status" aria-live="polite"
        @if (session('success')) data-message="{{ session('success') }}" data-type="success"
        @elseif (session('error')) data-message="{{ session('error') }}" data-type="error" @endif></div>

    <script src="{{ asset('js/injaz.js') }}"></script>
    @stack('scripts')
</body>
</html>
