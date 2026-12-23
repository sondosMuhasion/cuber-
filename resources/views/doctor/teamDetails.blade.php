@extends('parent')

@section('title', $team->name)

@php
    $tabs = [
        'overview' => ['label' => 'نظرة عامة', 'icon' => 'i-home'],
        'chat' => ['label' => 'قروب الفريق', 'icon' => 'i-message'],
        'files' => ['label' => 'ملفات الفريق', 'icon' => 'i-folder'],
        'grades' => ['label' => 'سجل الدرجات', 'icon' => 'i-chart'],
    ];
@endphp

@section('content')
    <div>
        <a href="{{ route('doctor.teams.index') }}" class="back-link"><svg class="ic"><use href="#i-chevron-right"/></svg> العودة إلى فرقي</a>
    </div>

    <div class="welcome">
        <div>
            <h2>{{ $team->name }}</h2>
            <p>{{ $team->project_title }} · {{ $team->members->count() }} أعضاء@if ($team->leader) · القائد: {{ $team->leader->name }}@endif</p>
        </div>
        <div class="welcome-actions">
            <a href="{{ route('tasks.create', ['team' => $team->id]) }}" class="btn btn-primary btn-sm"><svg class="ic"><use href="#i-plus"/></svg>مهمة جديدة</a>
            <a href="{{ route('announcements.create', ['team' => $team->id]) }}" class="btn btn-outline btn-sm"><svg class="ic"><use href="#i-megaphone"/></svg>إعلان للفريق</a>
        </div>
    </div>

    {{-- تبويبات صفحة الفريق --}}
    <div class="tabs">
        @foreach ($tabs as $key => $meta)
            <a href="{{ route('doctor.teams.show', ['team' => $team, 'tab' => $key]) }}" class="tab {{ $tab === $key ? 'active' : '' }}">
                <svg class="ic"><use href="#{{ $meta['icon'] }}"/></svg>{{ $meta['label'] }}
            </a>
        @endforeach
    </div>

    @if ($tab === 'overview')
        <div class="grid-main">
            <div class="stack">
                <div class="panel">
                    <div class="panel-head">
                        <h3>أعضاء الفريق</h3>
                        <span class="sub">{{ $team->members->count() }} طالب/ة</span>
                    </div>
                    @if ($team->members->isEmpty())
                        <div class="empty">
                            <svg class="ic"><use href="#i-users"/></svg>
                            <b>لا يوجد أعضاء في الفريق بعد</b>
                            <p>يقوم مشرف النظام بإضافة الطلاب إلى الفريق.</p>
                        </div>
                    @else
                        <div class="member-list">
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
                    @endif
                </div>

                <div class="panel">
                    <div class="panel-head">
                        <h3>مهام الفريق</h3>
                        <a href="{{ route('tasks.create', ['team' => $team->id]) }}" class="ghost-link">إضافة مهمة ←</a>
                    </div>
                    @if ($tasks->isEmpty())
                        <div class="empty">
                            <svg class="ic"><use href="#i-tasks"/></svg>
                            <b>لا توجد مهام لهذا الفريق بعد</b>
                            <p>أنشئ أول مهمة وحدد موعد التسليم والدرجة العظمى، وسيتم إشعار جميع أعضاء الفريق تلقائياً.</p>
                            <a href="{{ route('tasks.create', ['team' => $team->id]) }}" class="btn btn-primary btn-sm">إنشاء مهمة</a>
                        </div>
                    @else
                        <div class="task-list">
                            @foreach ($tasks as $task)
                                @php $due = $task->dueInfo(); @endphp
                                <a class="task" href="{{ route('tasks.show', $task) }}">
                                    <span class="task-mark"><svg class="ic"><use href="#i-file-text"/></svg></span>
                                    <span class="task-info">
                                        <b>{{ $task->title }}</b>
                                        <small>آخر موعد: {{ injaz_date($task->due_date, true) }} · {{ $task->submissions_count }} تسليم · {{ $task->comments_count }} تعليق</small>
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
            </div>

            <div class="stack">
                <div class="panel">
                    <div class="panel-head"><h3>بيانات المشروع</h3></div>
                    <p class="text-sm" style="line-height:1.85;color:var(--body-c)">{{ $team->description ?: 'لم يُضف وصف للمشروع بعد.' }}</p>
                    <hr class="divider">
                    <div class="kv-list">
                        <div class="kv"><span>الفريق</span><b>{{ $team->name }}</b></div>
                        <div class="kv"><span>الدكتور المشرف</span><b>{{ $team->supervisor?->name ?? '—' }}</b></div>
                        <div class="kv">
                            <span>قائد الفريق</span>
                            <b>
                                @if ($team->leader)
                                    <a href="{{ route('users.show', $team->leader) }}" style="color:inherit">{{ $team->leader->name }}</a>
                                @else
                                    —
                                @endif
                            </b>
                        </div>
                        <div class="kv"><span>عدد الأعضاء</span><b>{{ $team->members->count() }}</b></div>
                    </div>
                </div>

                <div class="panel">
                    <div class="panel-head"><h3>إجراءات سريعة</h3></div>
                    <div class="stack" style="gap:8px">
                        <a href="{{ route('doctor.teams.show', ['team' => $team, 'tab' => 'chat']) }}" class="btn btn-ghost btn-sm btn-block" style="margin-top:0"><svg class="ic"><use href="#i-message"/></svg>فتح قروب الفريق</a>
                        <a href="{{ route('doctor.teams.show', ['team' => $team, 'tab' => 'files']) }}" class="btn btn-ghost btn-sm btn-block" style="margin-top:0"><svg class="ic"><use href="#i-folder"/></svg>ملفات الفريق</a>
                        <a href="{{ route('doctor.teams.show', ['team' => $team, 'tab' => 'grades']) }}" class="btn btn-ghost btn-sm btn-block" style="margin-top:0"><svg class="ic"><use href="#i-chart"/></svg>سجل الدرجات</a>
                        <a href="{{ route('meetings.create', ['team' => $team->id]) }}" class="btn btn-ghost btn-sm btn-block" style="margin-top:0"><svg class="ic"><use href="#i-calendar"/></svg>تحديد لقاء للفريق</a>
                    </div>
                </div>
            </div>
        </div>
    @elseif ($tab === 'chat')
        <div class="panel">
            <div class="panel-head">
                <h3>قروب {{ $team->name }}</h3>
                <span class="sub">يمكنك حذف أي رسالة غير مناسبة، وتعديل رسائلك فقط</span>
            </div>
            @include('partials.chat', ['team' => $team, 'canPost' => true])
        </div>
    @elseif ($tab === 'files')
        <div class="grid-main">
            <div class="panel">
                <div class="panel-head">
                    <h3>ملفات الفريق</h3>
                    <span class="sub">{{ $files->count() }} ملف</span>
                </div>
                @if ($files->isEmpty())
                    <div class="empty">
                        <svg class="ic"><use href="#i-folder-open"/></svg>
                        <b>لا توجد ملفات بعد</b>
                        <p>لم يرفع الفريق أو الدكتور أي ملفات لهذا المشروع حتى الآن.</p>
                    </div>
                @else
                    <div class="task-list">
                        @foreach ($files as $file)
                            @php $canDelete = auth()->user()->can('delete', $file); @endphp
                            <div class="task">
                                <span class="task-mark"><svg class="ic"><use href="#{{ in_array(strtolower(pathinfo($file->original_name, PATHINFO_EXTENSION)), ['png','jpg','jpeg','webp','gif']) ? 'i-image' : 'i-file-text' }}"/></svg></span>
                                <span class="task-info">
                                    <b>{{ $file->original_name }}</b>
                                    <small>رفعه {{ $file->uploader?->name }} · {{ injaz_date($file->created_at, true) }} · {{ $file->sizeForHumans() }}</small>
                                </span>
                                <span class="actions">
                                    <a href="{{ route('downloads.team-file', $file) }}" class="icon-action" title="تنزيل الملف" aria-label="تنزيل {{ $file->original_name }}">
                                        <svg class="ic"><use href="#i-download"/></svg>
                                    </a>
                                    @if ($canDelete)
                                        <form method="POST" action="{{ route('doctor.team-files.destroy', $file) }}" data-confirm="هل تريد حذف الملف «{{ $file->original_name }}» من ملفات الفريق؟">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="icon-action danger" title="حذف الملف" aria-label="حذف {{ $file->original_name }}">
                                                <svg class="ic"><use href="#i-trash"/></svg>
                                            </button>
                                        </form>
                                    @endif
                                </span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="panel">
                <div class="panel-head">
                    <h3>رفع ملف مرجعي للفريق</h3>
                    <span class="sub">يظهر لجميع الأعضاء</span>
                </div>
                <form method="POST" action="{{ route('doctor.teams.files.store', $team) }}" enctype="multipart/form-data">
                    @csrf
                    <div class="upload-box">
                        <svg class="ic"><use href="#i-upload"/></svg><br>
                        <b>اختر ملفاً من جهازك</b><br>
                        <small>قوالب، أدلة، ملاحظات مراجعة... — حتى {{ (int) round(config('injaz.max_upload_kb') / 1024) }} ميجابايت</small><br>
                        <input type="file" name="file" data-file-target="doctorTeamFileName" aria-label="اختيار ملف" required>
                        <div id="doctorTeamFileName" class="file-name"></div>
                        @error('file')<p class="form-error mt-8">{{ $message }}</p>@enderror
                    </div>
                    <button type="submit" class="btn btn-primary btn-block"><svg class="ic"><use href="#i-upload"/></svg>رفع الملف للفريق</button>
                </form>
            </div>
        </div>
    @elseif ($tab === 'grades')
        <div class="panel">
            <div class="panel-head">
                <h3>سجل درجات الفريق</h3>
                <span class="sub">اضغط على أي خلية مصححة لفتح المهمة وتعديل الدرجة</span>
            </div>
            @if ($tasks->isEmpty())
                <div class="empty">
                    <svg class="ic"><use href="#i-chart"/></svg>
                    <b>لا توجد مهام بعد</b>
                    <p>أضف مهاماً للفريق أولاً ليظهر سجل الدرجات.</p>
                    <a href="{{ route('tasks.create', ['team' => $team->id]) }}" class="btn btn-primary btn-sm">إنشاء مهمة</a>
                </div>
            @elseif ($team->members->isEmpty())
                <div class="empty">
                    <svg class="ic"><use href="#i-users"/></svg>
                    <b>لا يوجد طلاب في الفريق</b>
                    <p>أضف الطلاب إلى الفريق من لوحة مشرف النظام.</p>
                </div>
            @else
                <div class="table-wrap">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>المهمة</th>
                                @foreach ($team->members as $member)
                                    <th class="center">{{ $member->name }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($tasks as $task)
                                <tr>
                                    <td class="cell-strong">
                                        <a href="{{ route('tasks.show', $task) }}">{{ $task->title }}</a>
                                        <div class="sub">من {{ $task->max_score }} · {{ injaz_date($task->due_date) }}</div>
                                    </td>
                                    @foreach ($team->members as $member)
                                        @php $sub = $task->submissions->firstWhere('user_id', $member->id); @endphp
                                        <td class="center num">
                                            @if ($sub && $sub->isGraded())
                                                <a href="{{ route('tasks.show', $task) }}#submission-{{ $sub->id }}" class="text-green text-bold" style="text-decoration:none">{{ $sub->grade }} / {{ $task->max_score }}</a>
                                            @elseif ($sub)
                                                <span class="pill info">بانتظار التصحيح</span>
                                            @elseif ($task->isPastDue())
                                                <span class="pill late">لم يسلّم</span>
                                            @else
                                                <span class="text-mute">—</span>
                                            @endif
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <p class="note">يمكنك تصحيح التسليمات وتعديل الدرجات وإضافة الملاحظات من صفحة كل مهمة.</p>
            @endif
        </div>
    @endif
@endsection
