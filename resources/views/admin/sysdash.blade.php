@extends('parent')

@section('title', 'لوحة التحكم')

@php
    $admin = auth()->user();
    $firstName = explode(' ', trim($admin->name))[0] ?? $admin->name;
    $monthNames = config('injaz.months');
@endphp

@section('content')
    <div class="welcome">
        <div>
            <h2>مرحباً {{ $firstName }}، لوحة تحكم المنصة</h2>
            <p>إدارة شاملة للمستخدمين والفرق والمهام والإعلانات واللقاءات ومتابعة كل نشاطات المنصة.</p>
        </div>
        <div class="welcome-actions">
            <a href="{{ route('admin.users.create') }}" class="btn btn-primary btn-sm"><svg class="ic"><use href="#i-plus"/></svg>مستخدم جديد</a>
            <a href="{{ route('admin.teams.create') }}" class="btn btn-outline btn-sm"><svg class="ic"><use href="#i-users"/></svg>فريق جديد</a>
            <a href="{{ route('tasks.create') }}" class="btn btn-ghost btn-sm"><svg class="ic"><use href="#i-tasks"/></svg>مهمة جديدة</a>
        </div>
    </div>

    {{-- إحصائيات المنصة --}}
    <div class="stats stats-6">
        <a class="callout-stat" href="{{ route('admin.users.index', ['role' => 'student']) }}">
            <strong>{{ $stats['students'] }}</strong>
            <span>طالب وطالبة</span>
        </a>
        <a class="callout-stat" href="{{ route('admin.users.index', ['role' => 'doctor']) }}">
            <strong>{{ $stats['doctors'] }}</strong>
            <span>دكتور مشرف</span>
        </a>
        <a class="callout-stat" href="{{ route('admin.teams.index') }}">
            <strong>{{ $stats['teams'] }}</strong>
            <span>فريق مشروع</span>
        </a>
        <a class="callout-stat" href="{{ route('tasks.index') }}">
            <strong>{{ $stats['tasks'] }}</strong>
            <span>مهمة</span>
        </a>
        <a class="callout-stat" href="{{ route('tasks.index') }}">
            <strong>{{ $stats['pending_grading'] }}</strong>
            <span>تسليم بانتظار التصحيح</span>
        </a>
        <a class="callout-stat" href="{{ route('admin.users.index', ['role' => 'student']) }}">
            <strong>{{ $stats['unassigned_students'] }}</strong>
            <span>طالب بدون فريق</span>
        </a>
    </div>

    <div class="grid-main">
        <div class="stack">
            {{-- الفرق --}}
            <div class="panel">
                <div class="panel-head">
                    <h2>الفرق ومشاريع التخرج</h2>
                    <a href="{{ route('admin.teams.index') }}" class="ghost-link">إدارة الفرق ←</a>
                </div>
                @if ($teams->isEmpty())
                    <div class="empty">
                        <svg class="ic"><use href="#i-users"/></svg>
                        <b>لا توجد فرق بعد</b>
                        <p>ابدأ بإنشاء أول فريق مشروع، وعيّن له الدكتور المشرف والطلاب الأعضاء.</p>
                        <a href="{{ route('admin.teams.create') }}" class="btn btn-primary btn-sm">إنشاء فريق</a>
                    </div>
                @else
                    <div class="table-wrap">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>الفريق والمشروع</th>
                                    <th>الدكتور المشرف</th>
                                    <th class="center">الأعضاء</th>
                                    <th class="center">المهام</th>
                                    <th class="center">إجراء</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($teams as $team)
                                    <tr>
                                        <td>
                                            <div class="cell-strong"><a href="{{ route('admin.teams.show', $team) }}">{{ $team->name }}</a></div>
                                            <div class="sub">{{ $team->project_title }}</div>
                                        </td>
                                        <td>
                                            @if ($team->supervisor)
                                                <a href="{{ route('users.show', $team->supervisor) }}">{{ $team->supervisor->name }}</a>
                                            @else
                                                <span class="text-mute">غير محدد</span>
                                            @endif
                                        </td>
                                        <td class="center num">{{ $team->members_count }}</td>
                                        <td class="center num">{{ $team->tasks_count }}</td>
                                        <td class="center">
                                            <div class="actions" style="justify-content:center">
                                                <a href="{{ route('admin.teams.show', $team) }}" class="icon-action" title="عرض الفريق" aria-label="عرض {{ $team->name }}"><svg class="ic"><use href="#i-eye"/></svg></a>
                                                <a href="{{ route('admin.teams.edit', $team) }}" class="icon-action" title="تعديل الفريق" aria-label="تعديل {{ $team->name }}"><svg class="ic"><use href="#i-edit"/></svg></a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            {{-- تسليمات بانتظار التصحيح --}}
            <div class="panel">
                <div class="panel-head">
                    <h2>أحدث التسليمات بانتظار التصحيح</h2>
                    <a href="{{ route('tasks.index') }}" class="ghost-link">كل المهام ←</a>
                </div>
                @if ($pendingSubmissions->isEmpty())
                    <div class="empty" style="padding:22px 16px">
                        <svg class="ic"><use href="#i-check-circle"/></svg>
                        <b>لا توجد تسليمات معلّقة</b>
                        <p>جميع التسليمات تمت مراجعتها من قِبل الدكاترة المشرفين.</p>
                    </div>
                @else
                    <div class="task-list">
                        @foreach ($pendingSubmissions as $submission)
                            <a class="task" href="{{ route('tasks.show', $submission->task) }}#submission-{{ $submission->id }}">
                                <span class="task-mark"><svg class="ic"><use href="#i-clock"/></svg></span>
                                <span class="task-info">
                                    <b>{{ $submission->student->name }} · {{ $submission->task->title }}</b>
                                    <small>فريق {{ $submission->task->team->name }} · {{ injaz_date($submission->created_at, true) }}@if ($submission->isLate()) · تسليم متأخر@endif</small>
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
        </div>

        <div class="stack">
            {{-- إجراءات سريعة --}}
            <div class="panel">
                <div class="panel-head"><h2>إجراءات سريعة</h2></div>
                <div class="stack" style="gap:8px">
                    <a href="{{ route('admin.users.create') }}" class="btn btn-ghost btn-sm btn-block" style="margin-top:0"><svg class="ic"><use href="#i-plus"/></svg>إضافة مستخدم جديد</a>
                    <a href="{{ route('admin.teams.create') }}" class="btn btn-ghost btn-sm btn-block" style="margin-top:0"><svg class="ic"><use href="#i-users"/></svg>إنشاء فريق مشروع</a>
                    <a href="{{ route('tasks.create') }}" class="btn btn-ghost btn-sm btn-block" style="margin-top:0"><svg class="ic"><use href="#i-tasks"/></svg>إضافة مهمة لفريق</a>
                    <a href="{{ route('announcements.create') }}" class="btn btn-ghost btn-sm btn-block" style="margin-top:0"><svg class="ic"><use href="#i-megaphone"/></svg>نشر إعلان عام</a>
                    <a href="{{ route('meetings.create') }}" class="btn btn-ghost btn-sm btn-block" style="margin-top:0"><svg class="ic"><use href="#i-calendar"/></svg>تحديد لقاء جديد</a>
                </div>
            </div>

            {{-- آخر الإعلانات --}}
            <div class="panel">
                <div class="panel-head">
                    <h2>آخر الإعلانات</h2>
                    <a href="{{ route('announcements.index') }}" class="ghost-link">الكل ←</a>
                </div>
                @if ($recentAnnouncements->isEmpty())
                    <div class="empty" style="padding:22px 16px">
                        <svg class="ic"><use href="#i-megaphone"/></svg>
                        <b>لا توجد إعلانات</b>
                        <p>لم يُنشر أي إعلان بعد.</p>
                    </div>
                @else
                    @foreach ($recentAnnouncements as $announcement)
                        <a class="announcement" href="{{ route('announcements.show', $announcement) }}">
                            <b>{{ $announcement->title }}</b>
                            <p>{{ $announcement->excerpt(90) }}</p>
                            <span class="ann-meta">{{ $announcement->author?->name }} · {{ injaz_date($announcement->created_at, true) }} · {{ $announcement->audienceLabel() }}</span>
                        </a>
                    @endforeach
                @endif
            </div>

            {{-- اللقاءات القادمة --}}
            <div class="panel">
                <div class="panel-head">
                    <h2>اللقاءات القادمة</h2>
                    <a href="{{ route('meetings.index') }}" class="ghost-link">الكل ←</a>
                </div>
                @if ($upcomingMeetings->isEmpty())
                    <div class="empty" style="padding:22px 16px">
                        <svg class="ic"><use href="#i-calendar"/></svg>
                        <b>لا توجد لقاءات قادمة</b>
                        <p>لم يتم تحديد مواعيد لقاءات قريبة.</p>
                    </div>
                @else
                    @foreach ($upcomingMeetings as $meeting)
                        <div class="meeting">
                            <div class="datebox">{{ $meeting->scheduled_at->day }}<small>{{ $monthNames[(int) $meeting->scheduled_at->month] }}</small></div>
                            <div class="meeting-body">
                                <b>{{ $meeting->title }}</b>
                                <small>{{ injaz_date($meeting->scheduled_at, true, true) }}@if ($meeting->location) · {{ $meeting->location }}@endif</small>
                                <small>{{ $meeting->audienceLabel() }}</small>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>
@endsection
