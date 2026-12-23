<!DOCTYPE html>
<html lang="ar" dir="rtl" data-theme="light" class="@yield('html-class')">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'تسجيل الدخول') · {{ config('injaz.name') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <script>
        (function () {
            try {
                var t = localStorage.getItem('injaz-theme');
                if (t === 'dark' || t === 'light') { document.documentElement.setAttribute('data-theme', t); }
            } catch (e) {}
        })();
    </script>
    {{-- تحميل مسبق لخط اسم المنصة (خط الرقعة) لتظهر شاشة البداية بالخط الصحيح فوراً --}}
    <link rel="preload" href="{{ asset('fonts/aref-ruqaa-700-arabic.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="{{ asset('css/injaz.css') }}">
</head>
<body>
    @include('partials.icons')
    @yield('content')

    <div id="toast" class="toast" role="status" aria-live="polite"
        @if (session('success')) data-message="{{ session('success') }}" data-type="success"
        @elseif (session('error')) data-message="{{ session('error') }}" data-type="error" @endif></div>

    <script src="{{ asset('js/injaz.js') }}"></script>
</body>
</html>
