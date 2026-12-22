@extends('layouts.app')

@section('title', 'الرئيسية')

@php
    $firstName = explode(' ', trim($student->name))[0] ?? $student->name;
    $taskIcons = ['i-file-text', 'i-database', 'i-presentation', 'i-chart', 'i-book'];
    $nextMeeting = $upcomingMeetings->first();
    $monthNames = config('injaz.months');
    $slideCount = (int) config('injaz.hero_slides', 11);
@endphp

@section('content')
    {{-- ============ سلايدر الترحيب بصور الخريجين (يتغير تلقائياً كل 4 ثوانٍ + أسهم تنقل) ============ --}}
    <section class="hero-card-dark" data-carousel aria-label="ترحيب وصور خريجين وخريجات">
        <div class="graduate-slides">
            @for ($i = 1; $i <= $slideCount; $i++)
                <img class="graduate-slide {{ $i === 1 ? 'active' : '' }}" src="{{ asset('images/hero/slide-'.$i.'.jpg') }}" alt="خريجون وخريجات يحتفلون بالتخرج" decoding="async">
            @endfor
        </div>
        <button type="button" class="hero-arrow hero-arrow--prev" data-slide-prev aria-label="الصورة السابقة">
            <svg class="ic"><use href="#i-chevron-right"/></svg>
        </button>
        <button type="button" class="hero-arrow hero-arrow--next" data-slide-next aria-label="الصورة التالية">
            <svg class="ic"><use href="#i-chevron-left"/></svg>
        </button>
        <div class="hero-copy">
            <span class="eyebrow">{{ config('injaz.semester') }} · {{ config('injaz.academic_year') }}</span>
            <h1>مرحباً {{ $firstName }}، أهلاً بعودتك</h1>
            <p class="hero-sub">تابع تقدم مشروعك، وتحقّق من آخر التحديثات والمهام المطلوبة.</p>
            <p class="hero-tagline">من أول خطوة… إلى لحظة الإنجاز </p>
            <div class="hero-actions">
                <a href="{{ route('student.tasks.index') }}" class="btn btn-primary">عرض المهام</a>
                <a href="{{ route('student.meetings.index') }}" class="btn btn-outline-on-dark">جدول اللقاءات</a>
            </div>
        </div>
        <div class="graduate-dots" aria-label="التنقل بين الصور">
            @for ($i = 0; $i < $slideCount; $i++)
                <button type="button" class="{{ $i === 0 ? 'active' : '' }}" data-slide-dot aria-label="الصورة {{ $i + 1 }}"></button>
            @endfor
        </div>
    </section>

    @if (! $team)
        <div class="alert alert-warning">
            <svg class="ic"><use href="#i-alert"/></svg>
            <div>لم يتم تعيينك في فريق بعد. تواصل مع مشرف النظام أو الدكتور المشرف لربطك بفريق المشروع.</div>
        </div>
    @endif

    <div class="grid-main">
        {{-- ============ العمود الرئيسي ============ --}}
        <div class="stack">
            {{-- مؤشر إنجاز المشروع --}}
            <div class="panel">
                <div class="panel-head">
                    <h2>مؤشر إنجاز المشروع</h2>
                    <span class="sub">يُحتسب حسب المهام التي سلّمتها</span>
                </div>
                <div class="progress-head">
                    <div>
                        <div class="sub">نسبة الإنجاز الكلية</div>
                        <strong>{{ $progress }}%</strong>
                    </div>
                    <div class="sub">{{ $submittedTasks }} من أصل {{ $totalTasks }} مهمة</div>
                </div>
                <div class="progress-track"><span style="width: {{ $progress }}%"></span></div>
                <div class="progress-foot">
                    <span>بداية المشروع</span>
                    <span>
                        @if ($totalTasks === 0)
                            لا توجد مهام بعد
                        @elseif ($remainingTasks === 0)
                            أنجزت جميع المهام المطلوبة 🎉
                        @else
                            متبقي {{ $remainingTasks }} مهمة للوصول إلى 100%
                        @endif
                    </span>
                </div>
            </div>

            {{-- المهام القادمة: كل مهمة تنقل إلى صفحتها لرفع الملف من الجهاز --}}
            <div class="panel">
                <div class="panel-head">
                    <h2>المهام القادمة</h2>
                    <span class="sub">اضغط على المهمة لفتح صفحتها ورفع ملف التسليم</span>
                </div>
                @if ($upcomingTasks->isEmpty())
                    <div class="empty">
                        <svg class="ic"><use href="#i-check-circle"/></svg>
                        <b>{{ $team ? 'لا توجد مهام قادمة' : 'بانتظار تعيينك في فريق' }}</b>
                        <p>{{ $team ? 'لقد سلّمت جميع المهام المطلوبة حتى الآن.' : 'ستظهر المهام هنا فور إضافتك إلى فريق المشروع.' }}</p>
                    </div>
                @else
                    <div class="task-list">
                        @foreach ($upcomingTasks as $task)
                            @php $due = $task->dueInfo(); @endphp
                            <a class="task" href="{{ route('student.tasks.show', $task) }}">
                                <span class="task-mark"><svg class="ic"><use href="#{{ $taskIcons[$loop->index % count($taskIcons)] }}"/></svg></span>
                                <span class="task-info">
                                    <b>{{ $task->title }}</b>
                                    <small>آخر موعد: {{ injaz_date($task->due_date, true) }}</small>
                                </span>
                                <span class="task-side">
                                    <span class="pill {{ $due['class'] }}">{{ $due['label'] }}</span>
                                    <span class="task-arrow"><svg class="ic"><use href="#i-chevron-left"/></svg></span>
                                </span>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- فريقي ومشرفي: كل اسم ينقل إلى الملف الشخصي --}}
            <div class="panel">
                <div class="panel-head">
                    <h2>فريقي ومشرفي</h2>
                    @if ($team)
                        <span class="pill done">الفريق نشط</span>
                    @endif
                </div>
                @if (! $team)
                    <div class="empty">
                        <svg class="ic"><use href="#i-users"/></svg>
                        <b>لست عضواً في أي فريق بعد</b>
                        <p>عند إضافتك إلى فريق مشروع التخرج ستظهر هنا بيانات الفريق والمشرف والأعضاء.</p>
                    </div>
                @else
                    <div class="team-row">
                        <div>
                            <div class="team-name">{{ $team->name }}</div>
                            <div class="sub" style="margin-top:4px">المشروع: {{ $team->project_title }}</div>
                            <div class="sub" style="margin-top:4px">
                                المشرف:
                                @if ($team->supervisor)
                                    <a href="{{ route('users.show', $team->supervisor) }}" style="font-weight:700">{{ $team->supervisor->name }}</a>
                                @else
                                    —
                                @endif
                            </div>
                            <div class="team-members">
                                @foreach ($team->members as $member)
                                    <a class="mini-avatar" href="{{ route('users.show', $member) }}" title="{{ $member->name }}">
                                        @if ($member->avatarUrl())
                                            <img src="{{ $member->avatarUrl() }}" alt="{{ $member->name }}">
                                        @else
                                            {{ $member->initials() }}
                                        @endif
                                    </a>
                                @endforeach
                                <a class="team-meta" href="{{ route('student.group') }}">{{ $team->members->count() }} أعضاء · عرض الفريق والقروب</a>
                            </div>
                        </div>
                        <div class="team-lead">
                            <div class="sub">قائد الفريق</div>
                            <b>
                                @if ($team->leader)
                                    <a href="{{ route('users.show', $team->leader) }}">{{ $team->leader->name }}</a>
                                @else
                                    —
                                @endif
                            </b>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        {{-- ============ العمود الجانبي ============ --}}
        <div class="stack">
            {{-- آخر إعلانات المشرف: كل إعلان ينقل إلى صفحته للتعليق --}}
            <div class="panel">
                <div class="panel-head">
                    <h2>آخر إعلانات المشرف</h2>
                    <span class="sub">تحديثات الفريق</span>
                </div>
                @if ($announcements->isEmpty())
                    <div class="empty" style="padding:22px 16px">
                        <svg class="ic"><use href="#i-megaphone"/></svg>
                        <b>لا توجد إعلانات بعد</b>
                        <p>ستظهر هنا إعلانات المشرف والدكتور المشرف.</p>
                    </div>
                @else
                    @foreach ($announcements as $announcement)
                        <a class="announcement" href="{{ route('student.announcements.show', $announcement) }}">
                            <b>{{ $announcement->title }}</b>
                            <p>{{ $announcement->excerpt(110) }}</p>
                            <span class="ann-meta">{{ $announcement->author?->name }} · {{ injaz_date($announcement->created_at, true) }}</span>
                        </a>
                    @endforeach
                @endif
            </div>

            {{-- اللقاء القادم --}}
            <div class="cta-strip-dark">
                <div class="panel-head">
                    <h2>اللقاء القادم</h2>
                    <span class="sub">مع المشرف</span>
                </div>
                @if ($nextMeeting)
                    <div class="meeting">
                        <div class="datebox">{{ $nextMeeting->scheduled_at->day }}<small>{{ $monthNames[(int) $nextMeeting->scheduled_at->month] }}</small></div>
                        <div class="meeting-body">
                            <b>{{ $nextMeeting->title }}</b>
                            <small>{{ injaz_date($nextMeeting->scheduled_at, true, true) }}</small>
                            @if ($nextMeeting->location)
                                <small>{{ $nextMeeting->location }}</small>
                            @endif
                        </div>
                    </div>
                @else
                    <p class="sub" style="color:rgba(255,255,255,.7)">لا توجد لقاءات قادمة حالياً. ستظهر هنا مواعيد اللقاءات التي يحددها المشرف.</p>
                @endif
                <a href="{{ route('student.meetings.index') }}" class="btn btn-primary btn-block">عرض جدول اللقاءات</a>
            </div>
        </div>
    </div>
@endsection
