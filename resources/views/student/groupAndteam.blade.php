@extends('layouts.app')

@section('title', 'الفريق والقروب')

@section('content')
    <div class="welcome">
        <div>
            <h2>الفريق والقروب</h2>
            <p>قناة تواصل خاصة بين أعضاء الفريق والمشرف، مع بيانات الفريق كاملة.</p>
        </div>
        @if ($team)
            <div class="welcome-actions">
                <a href="{{ route('student.files.index') }}" class="btn btn-ghost btn-sm"><svg class="ic"><use href="#i-folder"/></svg>ملفات الفريق</a>
            </div>
        @endif
    </div>

    @if (! $team)
        <div class="panel">
            <div class="empty">
                <svg class="ic"><use href="#i-users"/></svg>
                <b>لم يتم تعيينك في فريق بعد</b>
                <p>عند إضافتك إلى فريق مشروع التخرج من قِبل إدارة المنصة، ستظهر هنا بيانات الفريق وقناة التواصل الجماعية.</p>
            </div>
        </div>
    @else
        <div class="grid-main">
            <div class="stack">
                <div class="panel">
                    <div class="panel-head">
                        <h2>{{ $team->name }}</h2>
                        <span class="pill done">{{ $team->members->count() }} أعضاء + المشرف</span>
                    </div>
                    <div class="sub" style="font-size:14px">المشروع: <b class="text-ink">{{ $team->project_title }}</b></div>
                    @if ($team->description)
                        <p class="mt-8" style="font-size:14px;line-height:1.8;color:var(--body-c)">{{ $team->description }}</p>
                    @endif
                    <div class="meta-grid mt-16">
                        <span><svg class="ic"><use href="#i-tasks"/></svg> <b>{{ $team->tasks_count }}</b> مهمة</span>
                        <span><svg class="ic"><use href="#i-folder"/></svg> <b>{{ $team->files_count }}</b> ملف</span>
                        @if ($team->leader)
                            <span><svg class="ic"><use href="#i-award"/></svg> قائد الفريق: <b><a href="{{ route('users.show', $team->leader) }}" style="color:inherit">{{ $team->leader->name }}</a></b></span>
                        @endif
                    </div>

                    <hr class="divider">

                    <h3 style="margin-bottom:12px">أعضاء الفريق والمشرف</h3>
                    <div class="member-list">
                        @if ($team->supervisor)
                            <a class="member-card" href="{{ route('users.show', $team->supervisor) }}">
                                @include('partials.avatar', ['user' => $team->supervisor, 'class' => 'avatar-sm'])
                                <span>
                                    <b>{{ $team->supervisor->name }}</b>
                                    <small>المشرف على الفريق@if ($team->supervisor->department) · {{ $team->supervisor->department }}@endif</small>
                                </span>
                            </a>
                        @endif
                        @foreach ($team->members as $member)
                            <a class="member-card" href="{{ route('users.show', $member) }}">
                                @include('partials.avatar', ['user' => $member, 'class' => 'avatar-sm'])
                                <span>
                                    <b>{{ $member->name }}</b>
                                    <small>{{ $team->leader_id === $member->id ? 'قائد الفريق' : 'عضو الفريق' }} · {{ $member->identifier }}</small>
                                </span>
                            </a>
                        @endforeach
                    </div>
                </div>

                <div class="panel">
                    <div class="panel-head">
                        <h3>قروب {{ $team->name }}</h3>
                        <span class="sub">تعديل وحذف رسائلك متاح لك دائماً</span>
                    </div>
                    @include('partials.chat', ['team' => $team, 'canPost' => true])
                </div>
            </div>

            <div class="stack">
                <div class="panel">
                    <div class="panel-head">
                        <h3>قواعد المشاركة</h3>
                        <span class="pill no-dot info">نص وإيموجي فقط</span>
                    </div>
                    <div class="decision">
                        <b>بدون مرفقات</b>
                        <p>القروب مخصص للنقاش السريع بين الفريق والمشرف؛ شارك الملفات في صفحة «ملفات الفريق» أو في تسليم المهام.</p>
                    </div>
                    <div class="decision">
                        <b>تعديل الرسائل وحذفها</b>
                        <p>يمكنك تعديل أي رسالة أرسلتها أو حذفها في أي وقت، ويستطيع الدكتور المشرف ومشرف النظام حذف الرسائل غير المناسبة.</p>
                    </div>
                    <div class="decision">
                        <b>الإيموجي</b>
                        <p>اضغط على زر 😊 بجانب حقل الرسالة لإضافة إيموجي داخل رسالتك.</p>
                    </div>
                </div>

                @if ($team->supervisor)
                    <div class="panel">
                        <div class="panel-head"><h3>المشرف على الفريق</h3></div>
                        <div class="flex-row">
                            @include('partials.avatar', ['user' => $team->supervisor, 'class' => 'avatar-lg'])
                            <div>
                                <div class="team-name">{{ $team->supervisor->name }}</div>
                                <div class="sub">{{ $team->supervisor->department ?: 'دكتور مشرف' }}</div>
                                <a class="ghost-link mt-8" href="{{ route('users.show', $team->supervisor) }}">عرض الملف الشخصي ←</a>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    @endif
@endsection
