{{-- شريط التنقل الموحّد (Navbar): يحتوي في <header> واحد على الشريط العلوي (الشعار + الإشعارات + حساب المستخدم)
     وروابط أقسام المنصة حسب الدور، ويلتصق كاملاً أعلى الصفحة أثناء التمرير --}}
@php
    $navUser = auth()->user();
    $unreadCount = $navUser->notifications()->unread()->count();
@endphp
<header class="primary-nav">
    {{-- الصف الأول: الشعار + الإشعارات + حساب المستخدم (بدون زر تبديل المظهر لأنه موجود في صفحة الإعدادات) --}}
    <div class="nav-top">
        <div class="container nav-inner">
            <a href="{{ route('home') }}" class="brand" aria-label="إنجاز — الرئيسية">
                <img class="brand-logo" src="{{ asset('images/logo.png') }}" alt="شعار إنجاز">
                <span class="brand-text">
                    <span class="brand-name">إنجاز</span>
                    <small>منصة مشاريع التخرج · UCAS</small>
                </span>
            </a>
            <div class="head-actions">
                <a href="{{ route('notifications.index') }}" class="icon-btn" title="الإشعارات" aria-label="الإشعارات">
                    <svg class="ic"><use href="#i-bell"/></svg>
                    @if ($unreadCount > 0)<i class="dot" aria-hidden="true"></i>@endif
                </a>
                <div class="profile-wrap">
                    <button type="button" class="profile-trigger" data-profile-trigger aria-expanded="false" aria-haspopup="true">
                        @include('partials.avatar', ['user' => $navUser])
                        <span class="who">{{ $navUser->name }}<small>{{ $navUser->roleLabel() }}@if ($navUser->department) · {{ $navUser->department }}@endif</small></span>
                        <span class="profile-chevron">⌄</span>
                    </button>
                    <div class="profile-menu" data-profile-menu>
                        <a href="{{ route('profile.show') }}"><svg class="ic"><use href="#i-user"/></svg>الملف الشخصي</a>
                        <a href="{{ route('notifications.index') }}"><svg class="ic"><use href="#i-bell"/></svg>الإشعارات @if ($unreadCount > 0)<span class="menu-badge">{{ $unreadCount }}</span>@endif</a>

                        @if ($navUser->isStudent())
                            <a href="{{ route('student.grades.index') }}"><svg class="ic"><use href="#i-chart"/></svg>سجل الدرجات</a>
                            <a href="{{ route('student.private-files.index') }}"><svg class="ic"><use href="#i-folder"/></svg>الملفات الخاصة</a>
                        @elseif ($navUser->isDoctor())
                            <a href="{{ route('doctor.teams.index') }}"><svg class="ic"><use href="#i-users"/></svg>فرقي</a>
                            <a href="{{ route('doctor.students.index') }}"><svg class="ic"><use href="#i-cap"/></svg>طلابي</a>
                        @else
                            <a href="{{ route('admin.users.index') }}"><svg class="ic"><use href="#i-users"/></svg>إدارة المستخدمين</a>
                            <a href="{{ route('admin.teams.index') }}"><svg class="ic"><use href="#i-folder"/></svg>إدارة الفرق</a>
                        @endif

                        <a href="{{ route('settings.show') }}"><svg class="ic"><use href="#i-settings"/></svg>الإعدادات والمظهر</a>
                        <hr>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="logout-option"><svg class="ic"><use href="#i-logout"/></svg>تسجيل الخروج</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- الصف الثاني: روابط أقسام المنصة — تختلف حسب دور المستخدم الحالي --}}
    <nav class="subnav-strip" aria-label="أقسام المنصة">
        <div class="container subnav-inner">
            @if ($navUser->isStudent())
                <a href="{{ route('student.dashboard') }}" class="nav-item {{ request()->routeIs('student.dashboard') ? 'active' : '' }}"><span class="ico"><svg class="ic"><use href="#i-home"/></svg></span>الرئيسية</a>
                <a href="{{ route('student.group') }}" class="nav-item {{ request()->routeIs('student.group') ? 'active' : '' }}"><span class="ico"><svg class="ic"><use href="#i-users"/></svg></span>الفريق والقروب</a>
                <a href="{{ route('student.tasks.index') }}" class="nav-item {{ request()->routeIs('student.tasks.*') ? 'active' : '' }}"><span class="ico"><svg class="ic"><use href="#i-tasks"/></svg></span>المهام والتسليمات</a>
                <a href="{{ route('student.announcements.index') }}" class="nav-item {{ request()->routeIs('student.announcements.*') ? 'active' : '' }}"><span class="ico"><svg class="ic"><use href="#i-megaphone"/></svg></span>إعلانات المشرف</a>
                <a href="{{ route('student.meetings.index') }}" class="nav-item {{ request()->routeIs('student.meetings.*') ? 'active' : '' }}"><span class="ico"><svg class="ic"><use href="#i-calendar"/></svg></span>اللقاءات</a>
                <a href="{{ route('student.files.index') }}" class="nav-item {{ request()->routeIs('student.files.*') ? 'active' : '' }}"><span class="ico"><svg class="ic"><use href="#i-folder"/></svg></span>ملفات الفريق</a>
                <a href="{{ route('student.grades.index') }}" class="nav-item {{ request()->routeIs('student.grades.*') ? 'active' : '' }}"><span class="ico"><svg class="ic"><use href="#i-chart"/></svg></span>سجل الدرجات</a>
            @elseif ($navUser->isDoctor())
                <a href="{{ route('doctor.dashboard') }}" class="nav-item {{ request()->routeIs('doctor.dashboard') ? 'active' : '' }}"><span class="ico"><svg class="ic"><use href="#i-home"/></svg></span>الرئيسية</a>
                <a href="{{ route('doctor.teams.index') }}" class="nav-item {{ request()->routeIs('doctor.teams.*') ? 'active' : '' }}"><span class="ico"><svg class="ic"><use href="#i-users"/></svg></span>فرقي وطلابي</a>
                <a href="{{ route('tasks.index') }}" class="nav-item {{ request()->routeIs('tasks.*') ? 'active' : '' }}"><span class="ico"><svg class="ic"><use href="#i-tasks"/></svg></span>المهام والتسليمات</a>
                <a href="{{ route('announcements.index') }}" class="nav-item {{ request()->routeIs('announcements.*') ? 'active' : '' }}"><span class="ico"><svg class="ic"><use href="#i-megaphone"/></svg></span>الإعلانات</a>
                <a href="{{ route('meetings.index') }}" class="nav-item {{ request()->routeIs('meetings.*') ? 'active' : '' }}"><span class="ico"><svg class="ic"><use href="#i-calendar"/></svg></span>اللقاءات</a>
                <a href="{{ route('doctor.students.index') }}" class="nav-item {{ request()->routeIs('doctor.students.*') ? 'active' : '' }}"><span class="ico"><svg class="ic"><use href="#i-cap"/></svg></span>طلابي</a>
            @else
                <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><span class="ico"><svg class="ic"><use href="#i-home"/></svg></span>الرئيسية</a>
                <a href="{{ route('admin.users.index') }}" class="nav-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}"><span class="ico"><svg class="ic"><use href="#i-users"/></svg></span>المستخدمون</a>
                <a href="{{ route('admin.teams.index') }}" class="nav-item {{ request()->routeIs('admin.teams.*') ? 'active' : '' }}"><span class="ico"><svg class="ic"><use href="#i-folder"/></svg></span>الفرق</a>
                <a href="{{ route('tasks.index') }}" class="nav-item {{ request()->routeIs('tasks.*') ? 'active' : '' }}"><span class="ico"><svg class="ic"><use href="#i-tasks"/></svg></span>المهام</a>
                <a href="{{ route('announcements.index') }}" class="nav-item {{ request()->routeIs('announcements.*') ? 'active' : '' }}"><span class="ico"><svg class="ic"><use href="#i-megaphone"/></svg></span>الإعلانات</a>
                <a href="{{ route('meetings.index') }}" class="nav-item {{ request()->routeIs('meetings.*') ? 'active' : '' }}"><span class="ico"><svg class="ic"><use href="#i-calendar"/></svg></span>اللقاءات</a>
            @endif
        </div>
    </nav>
</header>
