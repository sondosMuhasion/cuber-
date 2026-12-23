@extends('parent')

@section('title', 'إدارة المستخدمين')

@php
    $rolePills = [
        '' => ['label' => 'الكل', 'count' => $counts['all'] ?? 0],
        'student' => ['label' => 'الطلاب', 'count' => $counts['student'] ?? 0],
        'doctor' => ['label' => 'الدكاترة', 'count' => $counts['doctor'] ?? 0],
        'admin' => ['label' => 'المشرفون', 'count' => $counts['admin'] ?? 0],
    ];
@endphp

@section('content')
    <div class="welcome">
        <div>
            <h2>إدارة المستخدمين</h2>
            <p>إضافة وتعديل وحذف حسابات الطلاب والدكاترة والمشرفين، والبحث حسب الاسم أو الرقم الجامعي أو البريد.</p>
        </div>
        <div class="welcome-actions">
            <a href="{{ route('admin.users.create') }}" class="btn btn-primary btn-sm"><svg class="ic"><use href="#i-plus"/></svg>مستخدم جديد</a>
        </div>
    </div>

    <div class="panel">
        <div class="panel-head">
            <h3>المستخدمون</h3>
            <span class="sub">{{ $users->total() }} مستخدم</span>
        </div>

        {{-- البحث --}}
        <form method="GET" action="{{ route('admin.users.index') }}" class="search-row">
            @if ($role)
                <input type="hidden" name="role" value="{{ $role }}">
            @endif
            <input type="text" name="q" value="{{ $search }}" class="input" placeholder="ابحث بالاسم أو الرقم الجامعي / اسم المستخدم أو البريد الإلكتروني..." aria-label="بحث">
            <button type="submit" class="btn btn-dark btn-sm"><svg class="ic"><use href="#i-eye"/></svg>بحث</button>
            @if ($search !== '')
                <a href="{{ route('admin.users.index', array_filter(['role' => $role])) }}" class="btn btn-ghost btn-sm">مسح البحث</a>
            @endif
        </form>

        {{-- تصنيف الأدوار --}}
        <div class="filter-pills">
            @foreach ($rolePills as $value => $pill)
                <a href="{{ route('admin.users.index', array_filter(['role' => $value, 'q' => $search])) }}"
                    class="filter-pill {{ (string) $role === (string) $value ? 'active' : '' }}">
                    {{ $pill['label'] }} ({{ $pill['count'] }})
                </a>
            @endforeach
        </div>

        @if ($users->isEmpty())
            <div class="empty">
                <svg class="ic"><use href="#i-users"/></svg>
                <b>لا يوجد مستخدمون مطابقون</b>
                <p>جرّب تغيير كلمة البحث أو التصنيف، أو أضف مستخدماً جديداً للمنصة.</p>
                <a href="{{ route('admin.users.create') }}" class="btn btn-primary btn-sm"><svg class="ic"><use href="#i-plus"/></svg>إضافة مستخدم</a>
            </div>
        @else
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>المستخدم</th>
                            <th>المعرّف</th>
                            <th>الدور</th>
                            <th>البريد الإلكتروني</th>
                            <th>القسم / التخصص</th>
                            <th>الفريق</th>
                            <th class="center">إجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                            @php
                                $roleClass = $user->isAdmin() ? 'role-admin' : ($user->isDoctor() ? 'role-doctor' : 'role-student');
                            @endphp
                            <tr>
                                <td>
                                    <div class="flex-row" style="gap:8px;flex-wrap:nowrap">
                                        @include('partials.avatar', ['user' => $user, 'class' => 'avatar-sm'])
                                        <div>
                                            <div class="cell-strong"><a href="{{ route('users.show', $user) }}">{{ $user->name }}</a></div>
                                            @if ($user->phone)
                                                <div class="sub">{{ $user->phone }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="num">{{ $user->identifier }}</td>
                                <td><span class="pill no-dot {{ $roleClass }}">{{ $user->roleLabel() }}</span></td>
                                <td>{{ $user->email ?: '—' }}</td>
                                <td>{{ $user->department ?: '—' }}</td>
                                <td>
                                    @if ($user->isStudent())
                                        @if ($user->team)
                                            <a href="{{ route('admin.teams.show', $user->team) }}">{{ $user->team->name }}</a>
                                        @else
                                            <span class="text-mute">بدون فريق</span>
                                        @endif
                                    @elseif ($user->isDoctor())
                                        <span class="text-mute">{{ $user->supervisedTeams()->count() }} فريق</span>
                                    @else
                                        <span class="text-mute">—</span>
                                    @endif
                                </td>
                                <td class="center">
                                    <div class="actions" style="justify-content:center">
                                        <a href="{{ route('admin.users.edit', $user) }}" class="icon-action" title="تعديل المستخدم" aria-label="تعديل {{ $user->name }}"><svg class="ic"><use href="#i-edit"/></svg></a>
                                        @if ($user->id !== auth()->id())
                                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}" data-confirm="هل تريد حذف المستخدم «{{ $user->name }}» وكل ما يتعلق بحسابه نهائياً؟">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="icon-action danger" title="حذف المستخدم" aria-label="حذف {{ $user->name }}"><svg class="ic"><use href="#i-trash"/></svg></button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{ $users->links() }}
        @endif
    </div>
@endsection
