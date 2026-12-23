@extends('parent')

@section('title', 'ملفي الشخصي')

@php
    $links = $user->socialLinks();
@endphp

@section('content')
    <div class="welcome">
        <div>
            <h2>ملفي الشخصي</h2>
            <p>راجع بياناتك الأكاديمية والشخصية. يمكنك تعديل الصورة الشخصية ومكان السكن والحالة الاجتماعية ورقم التواصل وحسابات التواصل الاجتماعي فقط.</p>
        </div>
        <div class="welcome-actions">
            <a href="{{ route('profile.edit') }}" class="btn btn-primary btn-sm"><svg class="ic"><use href="#i-edit"/></svg>تعديل الملف الشخصي</a>
        </div>
    </div>

    <div class="grid-main">
        <div class="stack">
            <div class="panel profile-details">
                @include('partials.avatar', ['user' => $user, 'class' => 'avatar-xl'])

                <h3 style="margin-top:14px">{{ $user->name }}</h3>
                <div class="sub">
                    {{ $user->roleLabel() }}@if ($user->department) · {{ $user->department }}@endif · {{ config('injaz.college') }}
                </div>

                @if ($user->hasSocialLinks())
                    <div class="flex-row mt-16" style="justify-content:center;flex-wrap:wrap">
                        @foreach ($links as $platform => $url)
                            <a class="social-chip" href="{{ $url }}" target="_blank" rel="noopener noreferrer">
                                <svg class="ic" style="width:14px;height:14px"><use href="#i-link"/></svg>
                                {{ ['facebook' => 'فيسبوك', 'instagram' => 'إنستغرام', 'linkedin' => 'لينكدإن', 'github' => 'جيت هب', 'twitter' => 'X (تويتر)'][$platform] ?? $platform }}
                            </a>
                        @endforeach
                    </div>
                @else
                    <p class="sub" style="margin-top:10px">لم تُضف حسابات تواصل اجتماعي بعد — يمكنك إضافتها من صفحة تعديل الملف.</p>
                @endif

                <div class="profile-fields">
                    <div>
                        <small>البريد الإلكتروني</small>
                        <b dir="ltr">{{ $user->email ?: '—' }}</b>
                    </div>
                    <div>
                        <small>{{ $user->identifierLabel() }}</small>
                        <b>{{ $user->identifier }}</b>
                    </div>
                    <div>
                        <small>الدور في المنصة</small>
                        <b>{{ $user->roleLabel() }}</b>
                    </div>
                    <div>
                        <small>القسم / التخصص</small>
                        <b>{{ $user->department ?: '—' }}</b>
                    </div>

                    @if ($user->isStudent())
                        <div>
                            <small>الفريق</small>
                            <b>
                                @if ($user->team)
                                    {{ $user->team->name }}@if ($user->isTeamLeader()) (قائد الفريق)@endif
                                @else
                                    لم يتم تعيينك في فريق بعد
                                @endif
                            </b>
                        </div>
                        <div>
                            <small>الدكتور المشرف</small>
                            <b>
                                @if ($user->team?->supervisor)
                                    <a href="{{ route('users.show', $user->team->supervisor) }}">{{ $user->team->supervisor->name }}</a>
                                @else
                                    —
                                @endif
                            </b>
                        </div>
                        <div>
                            <small>عنوان المشروع</small>
                            <b>{{ $user->team?->project_title ?? '—' }}</b>
                        </div>
                    @elseif ($user->isDoctor())
                        <div>
                            <small>الفرق تحت الإشراف</small>
                            <b>
                                @if ($user->supervisedTeams->isEmpty())
                                    لا توجد فرق بعد
                                @else
                                    @foreach ($user->supervisedTeams as $supervisedTeam)
                                        <a href="{{ route('users.show', $user) }}#team-{{ $supervisedTeam->id }}">{{ $supervisedTeam->name }}</a>@if (! $loop->last) · @endif
                                    @endforeach
                                @endif
                            </b>
                        </div>
                    @else
                        <div>
                            <small>الصلاحيات</small>
                            <b>صلاحيات كاملة على المنصة</b>
                        </div>
                    @endif

                    <div>
                        <small>رقم التواصل</small>
                        <b dir="ltr">{{ $user->phone ?: '—' }}</b>
                    </div>
                    <div>
                        <small>مكان السكن الحالي</small>
                        <b>{{ $user->housing_location ?: '—' }}</b>
                    </div>
                    <div>
                        <small>الحالة الاجتماعية</small>
                        <b>{{ $user->marital_status ?: '—' }}</b>
                    </div>
                    <div>
                        <small>عضو منذ</small>
                        <b>{{ injaz_date($user->created_at) }}</b>
                    </div>
                </div>

                <p class="note mb-0" style="text-align:center">
                    <svg class="ic" style="width:13px;height:13px"><use href="#i-lock"/></svg>
                    الاسم والرقم الجامعي / الوظيفي والبريد الإلكتروني والقسم والفريق والمشرف للقراءة فقط؛ تُعدَّل من قِبل إدارة المنصة.
                </p>
            </div>
        </div>

        <div class="stack">
            <div class="panel">
                <div class="panel-head"><h3>ماذا يمكنني تعديله؟</h3></div>
                <div class="decision">
                    <b>الصورة الشخصية</b>
                    <p>ارفع صورة جديدة (JPG · PNG · WEBP) بحجم لا يتجاوز 2 ميجابايت، أو احذف الصورة الحالية.</p>
                </div>
                <div class="decision">
                    <b>البيانات الشخصية</b>
                    <p>مكان السكن الحالي، الحالة الاجتماعية، ورقم التواصل.</p>
                </div>
                <div class="decision">
                    <b>حسابات التواصل الاجتماعي</b>
                    <p>فيسبوك، إنستغرام، لينكدإن، جيت هب، وX (تويتر) — تظهر كروابط في ملفك الشخصي.</p>
                </div>
                <a href="{{ route('profile.edit') }}" class="btn btn-primary btn-block"><svg class="ic"><use href="#i-edit"/></svg>تعديل بياناتي الشخصية</a>
            </div>

            <div class="panel">
                <div class="panel-head"><h3>روابط سريعة</h3></div>
                <div class="stack" style="gap:8px">
                    <a href="{{ route('notifications.index') }}" class="btn btn-ghost btn-sm btn-block" style="margin-top:0"><svg class="ic"><use href="#i-bell"/></svg>الإشعارات</a>
                    <a href="{{ route('settings.show') }}" class="btn btn-ghost btn-sm btn-block" style="margin-top:0"><svg class="ic"><use href="#i-settings"/></svg>الإعدادات والمظهر</a>
                    @if ($user->isStudent())
                        <a href="{{ route('student.grades.index') }}" class="btn btn-ghost btn-sm btn-block" style="margin-top:0"><svg class="ic"><use href="#i-chart"/></svg>سجل الدرجات</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
