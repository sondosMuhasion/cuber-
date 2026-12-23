@extends('parent')

@section('title', 'إدارة الفرق')

@section('content')
    <div class="welcome">
        <div>
            <h2>إدارة الفرق</h2>
            <p>إنشاء فرق مشاريع التخرج، وتعيين الدكتور المشرف وقائد الفريق والأعضاء، ومتابعة المهام والملفات.</p>
        </div>
        <div class="welcome-actions">
            <a href="{{ route('admin.teams.create') }}" class="btn btn-primary btn-sm"><svg class="ic"><use href="#i-plus"/></svg>فريق جديد</a>
        </div>
    </div>

    @if ($teams->isEmpty())
        <div class="panel">
            <div class="empty">
                <svg class="ic"><use href="#i-users"/></svg>
                <b>لا توجد فرق بعد</b>
                <p>ابدأ بإنشاء أول فريق مشروع تخرج، ثم عيّن له الدكتور المشرف والطلاب الأعضاء.</p>
                <a href="{{ route('admin.teams.create') }}" class="btn btn-primary btn-sm"><svg class="ic"><use href="#i-plus"/></svg>إنشاء فريق</a>
            </div>
        </div>
    @else
        <div class="grid-2">
            @foreach ($teams as $team)
                <div class="panel">
                    <div class="panel-head">
                        <h3>{{ $team->name }}</h3>
                        <span class="pill done">{{ $team->members_count }} أعضاء</span>
                    </div>
                    <div class="sub" style="font-size:14px;color:var(--ink);font-weight:700">{{ $team->project_title }}</div>
                    @if ($team->description)
                        <p class="mt-8 text-sm text-mute" style="line-height:1.8">{{ \Illuminate\Support\Str::limit($team->description, 140, '…') }}</p>
                    @endif

                    <div class="meta-grid mt-16">
                        <span>
                            <svg class="ic"><use href="#i-book"/></svg>
                            المشرف:
                            @if ($team->supervisor)
                                <b><a href="{{ route('users.show', $team->supervisor) }}" style="color:inherit">{{ $team->supervisor->name }}</a></b>
                            @else
                                <b>غير محدد</b>
                            @endif
                        </span>
                        <span><svg class="ic"><use href="#i-tasks"/></svg> <b>{{ $team->tasks_count }}</b> مهمة</span>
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
                        <a href="{{ route('admin.teams.show', $team) }}" class="btn btn-primary btn-sm">فتح الفريق</a>
                        <a href="{{ route('admin.teams.edit', $team) }}" class="btn btn-ghost btn-sm"><svg class="ic"><use href="#i-edit"/></svg>تعديل</a>
                        <form method="POST" action="{{ route('admin.teams.destroy', $team) }}" data-confirm="هل تريد حذف فريق «{{ $team->name }}» وكل مهامه وإعلاناته وملفاته نهائياً؟" style="margin-right:auto">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm"><svg class="ic"><use href="#i-trash"/></svg>حذف</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
        {{ $teams->links() }}
    @endif
@endsection
