@extends('parent')

@section('title', 'طلابي')

@section('content')
    <div class="welcome">
        <div>
            <h2>طلابي</h2>
            <p>جميع الطلاب المسجلين في الفرق التي تشرف عليها، مع الوصول السريع لملفاتهم الشخصية.</p>
        </div>
        <span class="pill done">{{ $students->total() }} طالب/ة</span>
    </div>

    <div class="panel">
        <div class="panel-head">
            <h3>قائمة الطلاب</h3>
            <div class="filter-pills">
                <a href="{{ route('doctor.students.index') }}" class="filter-pill {{ ! $selectedTeam ? 'active' : '' }}">كل الفرق</a>
                @foreach ($teams as $team)
                    <a href="{{ route('doctor.students.index', ['team' => $team->id]) }}" class="filter-pill {{ $selectedTeam === $team->id ? 'active' : '' }}">{{ $team->name }}</a>
                @endforeach
            </div>
        </div>

        @if ($students->isEmpty())
            <div class="empty">
                <svg class="ic"><use href="#i-cap"/></svg>
                <b>لا يوجد طلاب</b>
                <p>لم يُضف أي طالب إلى فرقك بعد، أو أن الفريق المحدد لا يحتوي على طلاب.</p>
            </div>
        @else
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>الطالب</th>
                            <th>الرقم الجامعي</th>
                            <th>الفريق</th>
                            <th>القسم / التخصص</th>
                            <th class="center">التسليمات</th>
                            <th class="center">الملف الشخصي</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($students as $student)
                            <tr>
                                <td>
                                    <div class="flex-row" style="gap:8px;flex-wrap:nowrap">
                                        @include('partials.avatar', ['user' => $student, 'class' => 'avatar-sm'])
                                        <span class="cell-strong"><a href="{{ route('users.show', $student) }}">{{ $student->name }}</a></span>
                                    </div>
                                </td>
                                <td class="num">{{ $student->identifier }}</td>
                                <td>
                                    @if ($student->team)
                                        <a href="{{ route('doctor.teams.show', $student->team) }}">{{ $student->team->name }}</a>
                                    @else
                                        —
                                    @endif
                                </td>
                                <td>{{ $student->department ?: '—' }}</td>
                                <td class="center num">{{ $student->submissions->count() }}</td>
                                <td class="center">
                                    <a href="{{ route('users.show', $student) }}" class="icon-action" title="عرض الملف الشخصي" aria-label="عرض الملف الشخصي لـ {{ $student->name }}">
                                        <svg class="ic"><use href="#i-user"/></svg>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{ $students->links() }}
        @endif
    </div>
@endsection
