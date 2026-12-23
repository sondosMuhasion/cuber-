@extends('parent')

@section('title', 'الرئيسية')

@php
    $firstName = explode(' ', trim($doctor->name))[0] ?? $doctor->name;
    $monthNames = config('injaz.months');
    $nextMeeting = $upcomingMeetings->first();
@endphp

@section('content')
    <div class="welcome">
        <div>
            <h2>مرحباً {{ $firstName }}، أهلاً بعودتك</h2>
            <p>تابع فرقك وطلابك، وانشر المهام والإعلانات، وراجع التسليمات الجديدة بانتظار التصحيح.</p>
        </div>
        <div class="welcome-actions">
            <a href="{{ route('tasks.create') }}" class="btn btn-primary btn-sm"><svg class="ic"><use href="#i-plus"/></svg>مهمة جديدة</a>
            <a href="{{ route('announcements.create') }}" class="btn btn-outline btn-sm"><svg class="ic"><use href="#i-megaphone"/></svg>إعلان جديد</a>
        </div>
    </div>

    <div class="stats stats-4">
        <a class="callout-stat" href="{{ route('doctor.teams.index') }}">
            <strong>{{ $teams->count() }}</strong>
            <span>فرق تحت إشرافك</span>
        </a>
        <a class="callout-stat" href="{{ route('doctor.students.index') }}">
            <strong>{{ $studentsCount }}</strong>
            <span>طالباً وطالبة</span>
        </a>
        <a class="callout-stat" href="{{ route('tasks.index') }}">
            <strong>{{ $pendingCount }}</strong>
            <span>تسليم بانتظار التصحيح</span>
        </a>
        <a class="callout-stat" href="{{ route('meetings.index') }}">
            <strong>{{ $upcomingMeetings->count() }}</strong>
            <span>لقاءات قادمة قريباً</span>
        </a>
    </div>

    <div class="grid-main">
        <div class="stack">
            {{-- التسليمات بانتظار التصحيح --}}
            <div class="panel">
                <div class="panel-head">
                    <h2>تسليمات بانتظار التصحيح</h2>
                    <a href="{{ route('tasks.index') }}" class="ghost-link">كل المهام ←</a>
                </div>
                @if ($pendingSubmissions->isEmpty())
                    <div class="empty">
                        <svg class="ic"><use href="#i-check-circle"/></svg>
                        <b>لا توجد تسليمات بانتظار التصحيح</b>
                        <p>جميع تسليمات طلابك تمت مراجعتها. عمل رائع!</p>
                    </div>
                @else
                    <div class="task-list">
                        @foreach ($pendingSubmissions as $submission)
                            <a class="task" href="{{ route('tasks.show', $submission->task) }}#submission-{{ $submission->id }}">
                                <span class="task-mark"><svg class="ic"><use href="#i-clock"/></svg></span>
                                <span class="task-info">
                                    <b>{{ $submission->student->name }} · {{ $submission->task->title }}</b>
                                    <small>فريق {{ $submission->task->team->name }} · سُلّم: {{ injaz_date($submission->created_at, true) }}@if ($submission->isLate()) · متأخر@endif</small>
                                </span>
                                <span class="task-side">
                                    <span class="pill info">بانتظار التصحيح</span>
                                    <span class="task-arrow"><svg class="ic"><use href="#i-chevron-left"/></svg></span>
                                </span>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- الفرق --}}
            <div class="panel">
                <div class="panel-head">
                    <h2>فرقي</h2>
                    <a href="{{ route('doctor.teams.index') }}" class="ghost-link">عرض الكل ←</a>
                </div>
                @if ($teams->isEmpty())
                    <div class="empty">
                        <svg class="ic"><use href="#i-users"/></svg>
                        <b>لا توجد فرق تحت إشرافك حالياً</b>
                        <p>يقوم مشرف النظام بربط الفرق بك. بعد ذلك ستظهر هنا مع أعضائها ومهامها.</p>
                    </div>
                @else
                    <div class="task-list">
                        @foreach ($teams as $team)
                            <a class="task" href="{{ route('doctor.teams.show', $team) }}">
                                <span class="task-mark"><svg class="ic"><use href="#i-users"/></svg></span>
                                <span class="task-info">
                                    <b>{{ $team->name }}</b>
                                    <small>{{ $team->project_title }} · {{ $team->members->count() }} أعضاء · {{ $team->tasks_count }} مهمة</small>
                                </span>
                                <span class="task-side">
                                    @if ($team->leader)
                                        <span class="sub">القائد: {{ $team->leader->name }}</span>
                                    @endif
                                    <span class="task-arrow"><svg class="ic"><use href="#i-chevron-left"/></svg></span>
                                </span>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <div class="stack">
            {{-- اللقاء القادم --}}
            <div class="cta-strip-dark">
                <div class="panel-head">
                    <h2>اللقاء القادم</h2>
                    <span class="sub">مع فرقك</span>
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
                            <small>{{ $nextMeeting->audienceLabel() }}</small>
                        </div>
                    </div>
                @else
                    <p class="sub" style="color:rgba(255,255,255,.7)">لا توجد لقاءات قادمة. يمكنك تحديد لقاء جديد لفرقك أو لفريق محدد.</p>
                @endif
                <a href="{{ route('meetings.create') }}" class="btn btn-primary btn-block">إضافة لقاء جديد</a>
                <a href="{{ route('meetings.index') }}" class="btn btn-outline-on-dark btn-block" style="margin-top:8px">إدارة اللقاءات</a>
            </div>

            {{-- آخر الإعلانات --}}
            <div class="panel">
                <div class="panel-head">
                    <h2>آخر الإعلانات</h2>
                    <a href="{{ route('announcements.index') }}" class="ghost-link">الإعلانات ←</a>
                </div>
                @if ($announcements->isEmpty())
                    <div class="empty" style="padding:22px 16px">
                        <svg class="ic"><use href="#i-megaphone"/></svg>
                        <b>لا توجد إعلانات بعد</b>
                        <p>انشر أول إعلان لفرقك أو لفريق محدد.</p>
                    </div>
                @else
                    @foreach ($announcements as $announcement)
                        <a class="announcement" href="{{ route('announcements.show', $announcement) }}">
                            <b>{{ $announcement->title }}</b>
                            <p>{{ $announcement->excerpt(100) }}</p>
                            <span class="ann-meta">{{ $announcement->author?->name }} · {{ injaz_date($announcement->created_at, true) }} · {{ $announcement->audienceLabel() }}</span>
                        </a>
                    @endforeach
                @endif
            </div>
        </div>
    </div>
@endsection
