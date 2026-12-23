@extends('parent')

@section('title', 'فرقي')

@section('content')
    <div class="welcome">
        <div>
            <h2>فرقي</h2>
            <p>الفرق التي تشرف عليها، مع متابعة الأعضاء والمهام والقروب وملفات المشروع وسجل الدرجات.</p>
        </div>
        <div class="welcome-actions">
            <a href="{{ route('tasks.create') }}" class="btn btn-primary btn-sm"><svg class="ic"><use href="#i-plus"/></svg>مهمة جديدة</a>
            <a href="{{ route('doctor.students.index') }}" class="btn btn-ghost btn-sm"><svg class="ic"><use href="#i-cap"/></svg>قائمة طلابي</a>
        </div>
    </div>

    @if ($teams->isEmpty())
        <div class="panel">
            <div class="empty">
                <svg class="ic"><use href="#i-users"/></svg>
                <b>لا توجد فرق تحت إشرافك حالياً</b>
                <p>يقوم مشرف النظام بتعيين الفرق لك. بعد ذلك ستظهر هنا مع أعضائها ومهامها وملفاتها.</p>
            </div>
        </div>
    @else
        <div class="grid-2">
            @foreach ($teams as $team)
                <div class="panel">
                    <div class="panel-head">
                        <h3>{{ $team->name }}</h3>
                        <span class="pill done">{{ $team->members->count() }} أعضاء</span>
                    </div>
                    <div class="sub" style="font-size:14px;color:var(--ink);font-weight:700">{{ $team->project_title }}</div>
                    @if ($team->description)
                        <p class="mt-8 text-sm text-mute" style="line-height:1.8">{{ \Illuminate\Support\Str::limit($team->description, 150, '…') }}</p>
                    @endif

                    <div class="meta-grid mt-16">
                        <span><svg class="ic"><use href="#i-tasks"/></svg> <b>{{ $team->tasks_count }}</b> مهمة</span>
                        <span><svg class="ic"><use href="#i-folder"/></svg> <b>{{ $team->files_count }}</b> ملف</span>
                        @if ($team->leader)
                            <span><svg class="ic"><use href="#i-award"/></svg> القائد: <b><a href="{{ route('users.show', $team->leader) }}" style="color:inherit">{{ $team->leader->name }}</a></b></span>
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
                        @if ($team->members->isEmpty())
                            <span class="sub">لم يُضف أعضاء بعد</span>
                        @endif
                    </div>

                    <hr class="divider">
                    <div class="actions">
                        <a href="{{ route('doctor.teams.show', $team) }}" class="btn btn-primary btn-sm">فتح الفريق</a>
                        <a href="{{ route('doctor.teams.show', ['team' => $team, 'tab' => 'chat']) }}" class="btn btn-ghost btn-sm"><svg class="ic"><use href="#i-message"/></svg>القروب</a>
                        <a href="{{ route('doctor.teams.show', ['team' => $team, 'tab' => 'grades']) }}" class="btn btn-ghost btn-sm"><svg class="ic"><use href="#i-chart"/></svg>سجل الدرجات</a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
