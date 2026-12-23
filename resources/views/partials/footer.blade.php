{{-- تذييل الموقع (داكن) — روابط حقيقية حسب دور المستخدم --}}
@php
    $footUser = auth()->user();
    $tasksUrl = $footUser->isStudent() ? route('student.tasks.index') : route('tasks.index');
    $annUrl = $footUser->isStudent() ? route('student.announcements.index') : route('announcements.index');
    $meetUrl = $footUser->isStudent() ? route('student.meetings.index') : route('meetings.index');
    $filesUrl = $footUser->isStudent() ? route('student.files.index') : route('admin.teams.index');
@endphp
<footer class="site-footer">
    <div class="container footer-grid">
        <div class="footer-brand">
            <span class="brand-name footer-brand-name">إنجاز</span>
            <p>منصة تنظيم ومتابعة مشاريع التخرج — الكلية الجامعية للعلوم التطبيقية (UCAS). مساحة أكاديمية موحدة تجمع فريقك ومشرفك ومتابعة إنجاز المشروع في مكان واحد.</p>
        </div>
        <div class="footer-col">
            <h3>المنصة</h3>
            <a href="{{ route('home') }}">الرئيسية</a>
            <a href="{{ $tasksUrl }}">المهام والتسليمات</a>
            <a href="{{ $annUrl }}">الإعلانات</a>
            <a href="{{ $meetUrl }}">اللقاءات</a>
        </div>
        <div class="footer-col">
            <h3>متابعة المشروع</h3>
            <a href="{{ $filesUrl }}">ملفات المشروع</a>
            <a href="{{ route('notifications.index') }}">الإشعارات</a>
            <a href="{{ route('profile.show') }}">الملف الشخصي</a>
            <a href="{{ route('settings.show') }}">الإعدادات</a>
        </div>
        <div class="footer-col">
            <h3>الكلية</h3>
            <a href="https://www.ucas.edu.ps" target="_blank" rel="noopener">الكلية الجامعية للعلوم التطبيقية</a>
            <a href="https://www.ucas.edu.ps" target="_blank" rel="noopener">بوابة الطالب</a>
            <a href="{{ route('settings.show') }}">المظهر والوضع الداكن</a>
        </div>
    </div>
    <div class="container footer-legal">
        <span>© {{ date('Y') }} إنجاز — جميع الحقوق محفوظة</span>
        <span>{{ config('injaz.semester') }} · {{ config('injaz.academic_year') }}</span>
    </div>
</footer>
