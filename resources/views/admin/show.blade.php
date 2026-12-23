@extends('parent')

@section('title', $task->title)

@php
    $user = auth()->user();
    $due = $task->dueInfo();
    $members = $task->team->members;
    $gradedCount = $submissions->filter(fn ($s) => $s->isGraded())->count();
    $pendingCount = $submissions->filter(fn ($s) => ! $s->isGraded())->count();
@endphp

@section('content')
    <div>
        <a href="{{ route('tasks.index') }}" class="back-link"><svg class="ic"><use href="#i-chevron-right"/></svg> العودة إلى المهام</a>
    </div>

    <div class="welcome">
        <div>
            <h2>{{ $task->title }}</h2>
            <p>فريق {{ $task->team->name }} · موعد التسليم: {{ injaz_date($task->due_date, true, true) }} · الدرجة العظمى: {{ $task->max_score }}</p>
        </div>
        <div class="welcome-actions">
            <span class="pill {{ $due['class'] }}">{{ $due['label'] }}</span>
            <a href="{{ route('tasks.edit', $task) }}" class="btn btn-ghost btn-sm"><svg class="ic"><use href="#i-edit"/></svg>تعديل المهمة</a>
            <form method="POST" action="{{ route('tasks.destroy', $task) }}" data-confirm="هل تريد حذف المهمة «{{ $task->title }}» وكل تسليماتها وتعليقاتها؟">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm"><svg class="ic"><use href="#i-trash"/></svg>حذف</button>
            </form>
        </div>
    </div>

    <div class="grid-main">
        <div class="stack">
            {{-- تسليمات الطلاب --}}
            <div class="panel">
                <div class="panel-head">
                    <h2>تسليمات الطلاب</h2>
                    <span class="sub">{{ $submissions->count() }} من {{ $members->count() }} طالب سلّموا · {{ $gradedCount }} مصحح · {{ $pendingCount }} بانتظار التصحيح</span>
                </div>

                @if ($members->isEmpty())
                    <div class="empty">
                        <svg class="ic"><use href="#i-users"/></svg>
                        <b>لا يوجد طلاب في هذا الفريق</b>
                        <p>أضف الطلاب إلى الفريق من لوحة مشرف النظام لتتمكن من متابعة تسليماتهم.</p>
                    </div>
                @else
                    @foreach ($members as $member)
                        @php $sub = $submissions->get($member->id); @endphp
                        <div id="{{ $sub ? 'submission-'.$sub->id : 'member-'.$member->id }}" style="{{ $loop->first ? '' : 'border-top:1px solid var(--line);padding-top:20px;margin-top:20px' }}">
                            <div class="flex-between" style="align-items:flex-start">
                                <div class="flex-row" style="flex-wrap:nowrap">
                                    @include('partials.avatar', ['user' => $member, 'class' => 'avatar-sm'])
                                    <div>
                                        <div class="text-bold text-ink" style="font-size:15px">
                                            <a href="{{ route('users.show', $member) }}" style="color:inherit;text-decoration:none">{{ $member->name }}</a>
                                            @if ($task->team->leader_id === $member->id)
                                                <span class="pill no-dot done" style="margin-right:4px">قائد الفريق</span>
                                            @endif
                                        </div>
                                        <div class="sub">{{ $member->identifier }}</div>
                                    </div>
                                </div>
                                <div class="actions">
                                    @if (! $sub)
                                        <span class="pill {{ $task->isPastDue() ? 'late' : 'idle' }}">{{ $task->isPastDue() ? 'لم يسلّم · انتهى الموعد' : 'لم يسلّم بعد' }}</span>
                                    @elseif ($sub->isGraded())
                                        <span class="pill done">مصحح · {{ $sub->grade }}/{{ $task->max_score }}</span>
                                    @else
                                        <span class="pill info">بانتظار التصحيح</span>
                                    @endif
                                </div>
                            </div>

                            @if (! $sub)
                                <p class="note" style="margin:10px 0 0">لم يقم {{ $member->name }} برفع ملف لهذه المهمة حتى الآن.</p>
                            @else
                                <div class="submission-box" style="margin-top:12px">
                                    <div class="submission-file">
                                        <span class="task-mark"><svg class="ic"><use href="#i-file-text"/></svg></span>
                                        <span class="task-info">
                                            <b>{{ $sub->original_name }}</b>
                                            <small>تم الرفع: {{ injaz_date($sub->created_at, true) }}@if ($sub->isLate()) · تسليم متأخر@endif</small>
                                        </span>
                                        <a href="{{ route('downloads.submission', $sub) }}" class="btn btn-dark btn-sm" style="margin-right:auto"><svg class="ic"><use href="#i-download"/></svg>تنزيل الملف</a>
                                    </div>

                                    @if ($sub->notes)
                                        <div class="feedback-box">
                                            <b>ملاحظات الطالب عند التسليم</b>
                                            <p>{{ $sub->notes }}</p>
                                        </div>
                                    @endif

                                    @if ($sub->isGraded())
                                        <div class="feedback-box">
                                            <b>آخر تصحيح: {{ $sub->grade }} / {{ $task->max_score }} ({{ injaz_grade_label($sub->percentage()) }}) — {{ $sub->grader?->name }} · {{ injaz_date($sub->graded_at, true) }}</b>
                                            <p>{{ $sub->feedback ?: 'لا توجد ملاحظات.' }}</p>
                                        </div>
                                    @endif

                                    <form method="POST" action="{{ route('submissions.grade', $sub) }}" class="form-grid">
                                        @csrf
                                        @method('PUT')
                                        <div class="form-grid-2 form-grid">
                                            <div class="form-group">
                                                <label for="grade-{{ $sub->id }}" class="field-label">{{ $sub->isGraded() ? 'تعديل الدرجة' : 'الدرجة' }} (من {{ $task->max_score }}) <span class="req">*</span></label>
                                                <input type="number" id="grade-{{ $sub->id }}" name="grade" class="input" min="0" max="{{ $task->max_score }}" step="1" value="{{ $sub->grade }}" required>
                                            </div>
                                            <div class="form-group">
                                                <label for="feedback-{{ $sub->id }}" class="field-label">ملاحظات الدكتور للطالب</label>
                                                <textarea id="feedback-{{ $sub->id }}" name="feedback" class="textarea" rows="2" maxlength="2000" style="min-height:44px" placeholder="ملاحظات تظهر للطالب مع الدرجة...">{{ $sub->feedback }}</textarea>
                                            </div>
                                        </div>
                                        @error('grade')<p class="form-error">{{ $message }}</p>@enderror
                                        @error('feedback')<p class="form-error">{{ $message }}</p>@enderror
                                        <div>
                                            <button type="submit" class="btn btn-primary btn-sm"><svg class="ic"><use href="#i-check"/></svg>{{ $sub->isGraded() ? 'تحديث الدرجة وإشعار الطالب' : 'حفظ الدرجة وإشعار الطالب' }}</button>
                                        </div>
                                    </form>
                                </div>
                            @endif
                        </div>
                    @endforeach
                @endif

                <p class="note">بعد حفظ الدرجة يُغلق التسليم ولا يستطيع الطالب استبدال الملف، وتصله إشعار بالدرجة والملاحظات.</p>
            </div>

            {{-- النقاش والتعليقات --}}
            @include('partials.comments', [
                'comments' => $task->comments,
                'action' => route('tasks.comments.store', $task),
                'deleteRoute' => 'tasks.comments.destroy',
            ])
        </div>

        <div class="stack">
            <div class="panel">
                <div class="panel-head">
                    <h2>تفاصيل المهمة</h2>
                    <span class="sub">{{ $task->comments_count }} تعليق</span>
                </div>
                @if ($task->description)
                    <p class="pre-line" style="font-size:14px;line-height:1.9;color:var(--body-c)">{{ $task->description }}</p>
                @else
                    <p class="text-mute text-sm">لا يوجد وصف إضافي لهذه المهمة.</p>
                @endif

                @if ($task->hasAttachment())
                    <hr class="divider">
                    <div class="attachment-row">
                        <span class="task-mark"><svg class="ic"><use href="#i-file-text"/></svg></span>
                        <span class="task-info">
                            <b>{{ $task->attachment_name }}</b>
                            <small>ملف مرفق مع المهمة</small>
                        </span>
                        <a href="{{ route('downloads.task-attachment', $task) }}" class="btn btn-ghost btn-sm"><svg class="ic"><use href="#i-download"/></svg>تنزيل</a>
                    </div>
                @endif
            </div>

            <div class="panel">
                <div class="panel-head"><h3>بطاقة المهمة</h3></div>
                <div class="kv-list">
                    <div class="kv"><span>الفريق</span><b>{{ $task->team->name }}</b></div>
                    <div class="kv">
                        <span>الدكتور المشرف</span>
                        <b>
                            @if ($task->team->supervisor)
                                <a href="{{ route('users.show', $task->team->supervisor) }}" style="color:inherit">{{ $task->team->supervisor->name }}</a>
                            @else
                                —
                            @endif
                        </b>
                    </div>
                    <div class="kv"><span>أنشأها</span><b>{{ $task->author?->name ?? '—' }}</b></div>
                    <div class="kv"><span>تاريخ الإنشاء</span><b>{{ injaz_date($task->created_at, true) }}</b></div>
                    <div class="kv"><span>موعد التسليم</span><b>{{ injaz_date($task->due_date, true, true) }}</b></div>
                    <div class="kv"><span>الدرجة العظمى</span><b>{{ $task->max_score }}</b></div>
                    <div class="kv"><span>عدد الأعضاء</span><b>{{ $members->count() }}</b></div>
                </div>
            </div>
        </div>
    </div>
@endsection
