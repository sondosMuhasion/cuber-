@extends('parent')

@section('title', 'ملف ' . $profileUser->name)

@php
    $links = $profileUser->socialLinks();
    $backUrl = url()->previous();
    $isSafeBack = $backUrl && $backUrl !== url()->current() && str_starts_with($backUrl, url('/'));
@endphp

@section('content')
    <div>
        <a href="{{ $isSafeBack ? $backUrl : route('home') }}" class="back-link"><svg class="ic"><use href="#i-chevron-right"/></svg> رجوع</a>
    </div>

    <div class="welcome">
        <div>
            <h2>الملف الشخصي</h2>
            <p>البيانات العامة لـ {{ $profileUser->name }} داخل منصة إنجاز.</p>
        </div>
        @if ($isOwnProfile)
            <div class="welcome-actions">
                <a href="{{ route('profile.edit') }}" class="btn btn-primary btn-sm"><svg class="ic"><use href="#i-edit"/></svg>تعديل ملفي الشخصي</a>
            </div>
        @endif
    </div>

    <div class="grid-main">
        <div class="stack">
            <div class="panel profile-details">
                @include('partials.avatar', ['user' => $profileUser, 'class' => 'avatar-xl'])
                <h3 style="margin-top:14px">{{ $profileUser->name }}</h3>
                <div class="sub">
                    {{ $profileUser->roleLabel() }}@if ($profileUser->department) · {{ $profileUser->department }}@endif · {{ config('injaz.college') }}
                </div>

                @if ($profileUser->hasSocialLinks())
                    <div class="flex-row mt-16" style="justify-content:center;flex-wrap:wrap">
                        @foreach ($links as $platform => $url)
                            <a class="social-chip" href="{{ $url }}" target="_blank" rel="noopener noreferrer">
                                <svg class="ic" style="width:14px;height:14px"><use href="#i-link"/></svg>
                                {{ ['facebook' => 'فيسبوك', 'instagram' => 'إنستغرام', 'linkedin' => 'لينكدإن', 'github' => 'جيت هب', 'twitter' => 'X (تويتر)'][$platform] ?? $platform }}
                            </a>
                        @endforeach
                    </div>
                @endif

                <div class="profile-fields">
                    <div>
                        <small>{{ $profileUser->identifierLabel() }}</small>
                        <b>{{ $profileUser->identifier }}</b>
                    </div>
                    <div>
                        <small>الدور في المنصة</small>
                        <b>{{ $profileUser->roleLabel() }}</b>
                    </div>
                    <div>
                        <small>القسم / التخصص</small>
                        <b>{{ $profileUser->department ?: '—' }}</b>
                    </div>
                    <div>
                        <small>البريد الإلكتروني</small>
                        <b dir="ltr">{{ $profileUser->email ?: '—' }}</b>
                    </div>
                    <div>
                        <small>رقم التواصل</small>
                        <b dir="ltr">{{ $profileUser->phone ?: '—' }}</b>
                    </div>
                    <div>
                        <small>مكان السكن الحالي</small>
                        <b>{{ $profileUser->housing_location ?: '—' }}</b>
                    </div>
                    <div>
                        <small>الحالة الاجتماعية</small>
                        <b>{{ $profileUser->marital_status ?: '—' }}</b>
                    </div>
                    <div>
                        <small>عضو منذ</small>
                        <b>{{ injaz_date($profileUser->created_at) }}</b>
                    </div>
                </div>

                @if ($isOwnProfile)
                    <a href="{{ route('profile.edit') }}" class="btn btn-primary btn-sm"><svg class="ic"><use href="#i-edit"/></svg>تعديل البيانات الشخصية</a>
                @endif
            </div>
        </div>

        <div class="stack">
            @if ($profileUser->isStudent() && $profileUser->team)
                <div class="panel">
                    <div class="panel-head">
                        <h3>الفريق ومشروع التخرج</h3>
                        <span class="pill done">{{ $profileUser->isTeamLeader() ? 'قائد الفريق' : 'عضو الفريق' }}</span>
                    </div>
                    <div class="team-name">{{ $profileUser->team->name }}</div>
                    <div class="sub" style="margin-top:4px">المشروع: {{ $profileUser->team->project_title }}</div>
                    @if ($profileUser->team->supervisor)
                        <hr class="divider">
                        <div class="flex-row">
                            @include('partials.avatar', ['user' => $profileUser->team->supervisor, 'class' => 'avatar-sm'])
                            <div>
                                <div class="sub">الدكتور المشرف</div>
                                <b><a href="{{ route('users.show', $profileUser->team->supervisor) }}" style="color:inherit;text-decoration:none">{{ $profileUser->team->supervisor->name }}</a></b>
                            </div>
                        </div>
                    @endif
                    @if ($profileUser->team->leader)
                        <hr class="divider">
                        <div class="flex-row">
                            @include('partials.avatar', ['user' => $profileUser->team->leader, 'class' => 'avatar-sm'])
                            <div>
                                <div class="sub">قائد الفريق</div>
                                <b><a href="{{ route('users.show', $profileUser->team->leader) }}" style="color:inherit;text-decoration:none">{{ $profileUser->team->leader->name }}</a></b>
                            </div>
                        </div>
                    @endif
                    <hr class="divider">
                    <div class="sub" style="margin-bottom:8px">أعضاء الفريق</div>
                    <div class="member-list">
                        @foreach ($profileUser->team->members as $member)
                            <a class="member-card" href="{{ route('users.show', $member) }}">
                                @include('partials.avatar', ['user' => $member, 'class' => 'avatar-sm'])
                                <span>
                                    <b>{{ $member->name }}</b>
                                    <small>{{ $profileUser->team->leader_id === $member->id ? 'قائد الفريق' : 'عضو الفريق' }}</small>
                                </span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @elseif ($profileUser->isStudent())
                <div class="panel">
                    <div class="empty" style="padding:24px 16px">
                        <svg class="ic"><use href="#i-users"/></svg>
                        <b>لم يتم تعيينه في فريق بعد</b>
                        <p>سيظهر فريق المشروع هنا فور إضافته من قِبل إدارة المنصة.</p>
                    </div>
                </div>
            @elseif ($profileUser->isDoctor())
                <div class="panel">
                    <div class="panel-head">
                        <h3>الفرق تحت الإشراف</h3>
                        <span class="sub">{{ $profileUser->supervisedTeams->count() }} فريق</span>
                    </div>
                    @if ($profileUser->supervisedTeams->isEmpty())
                        <div class="empty" style="padding:24px 16px">
                            <svg class="ic"><use href="#i-users"/></svg>
                            <b>لا توجد فرق تحت إشرافه حالياً</b>
                            <p>ستظهر الفرق هنا عند تعيينها من قِبل مشرف النظام.</p>
                        </div>
                    @else
                        <div class="task-list">
                            @foreach ($profileUser->supervisedTeams as $team)
                                <div class="task" id="team-{{ $team->id }}">
                                    <span class="task-mark"><svg class="ic"><use href="#i-users"/></svg></span>
                                    <span class="task-info">
                                        <b>{{ $team->name }}</b>
                                        <small>{{ $team->project_title }} · {{ $team->members()->count() }} أعضاء</small>
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            @else
                <div class="panel">
                    <div class="panel-head"><h3>مشرف النظام</h3></div>
                    <p class="text-sm text-mute" style="line-height:1.85;margin:0">
                        {{ $profileUser->name }} هو مشرف منصة إنجاز، يملك صلاحيات كاملة لإدارة المستخدمين والفرق والمهام والإعلانات واللقاءات في المنصة.
                    </p>
                </div>
            @endif
        </div>
    </div>
@endsection
