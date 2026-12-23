@extends('parent')

@section('title', 'المهام والتسليمات')

@php $user = auth()->user(); @endphp

@section('content')
    <div class="welcome">
        <div>
            <h2>المهام والتسليمات</h2>
            <p>
                @if ($user->isAdmin())
                    إدارة مهام جميع الفرق، ومتابعة تسليمات الطلاب وتصحيحها وإرسال الملاحظات.
                @else
                    أنشئ المهام لفرقك، وتابع تسليمات الطلاب وصححها وأضف ملاحظاتك.
                @endif
            </p>
        </div>
        <div class="welcome-actions">
            <a href="{{ route('tasks.create') }}" class="btn btn-primary btn-sm"><svg class="ic"><use href="#i-plus"/></svg>مهمة جديدة</a>
        </div>
    </div>

    <div class="panel">
        <div class="panel-head">
            <h3>المهام</h3>
            <div class="filter-pills">
                <a href="{{ route('tasks.index') }}" class="filter-pill {{ ! $selectedTeam ? 'active' : '' }}">كل الفرق</a>
                @foreach ($teams as $team)
                    <a href="{{ route('tasks.index', ['team' => $team->id]) }}" class="filter-pill {{ $selectedTeam === $team->id ? 'active' : '' }}">{{ $team->name }}</a>
                @endforeach
            </div>
        </div>

        @if ($teams->isEmpty())
            <div class="empty">
                <svg class="ic"><use href="#i-tasks"/></svg>
                <b>لا توجد فرق متاحة</b>
                <p>يجب أن يشرف عليك مشرف النظام على فريق واحد على الأقل لتتمكن من إضافة المهام.</p>
            </div>
        @elseif ($tasks->isEmpty())
            <div class="empty">
                <svg class="ic"><use href="#i-tasks"/></svg>
                <b>لا توجد مهام</b>
                <p>لم تُنشئ أي مهمة بعد@if ($selectedTeam) لهذا الفريق@endif. ابدأ بإنشاء مهمة جديدة وحدد موعد التسليم والدرجة العظمى.</p>
                <a href="{{ route('tasks.create') }}" class="btn btn-primary btn-sm"><svg class="ic"><use href="#i-plus"/></svg>إنشاء مهمة</a>
            </div>
        @else
            <div class="task-list">
                @foreach ($tasks as $task)
                    @php
                        $due = $task->dueInfo();
                        $memberCount = $task->team->members()->count();
                    @endphp
                    <div class="task">
                        <span class="task-mark"><svg class="ic"><use href="#i-file-text"/></svg></span>
                        <span class="task-info">
                            <b><a href="{{ route('tasks.show', $task) }}" style="color:inherit;text-decoration:none">{{ $task->title }}</a></b>
                            <small>
                                فريق {{ $task->team->name }} · آخر موعد: {{ injaz_date($task->due_date, true) }}
                                · {{ $task->submissions_count }} / {{ $memberCount }} تسليم · {{ $task->comments_count }} تعليق
                            </small>
                        </span>
                        <span class="task-side">
                            <span class="pill {{ $due['class'] }}">{{ $due['label'] }}</span>
                            <a href="{{ route('tasks.show', $task) }}" class="icon-action" title="عرض المهمة والتسليمات" aria-label="عرض {{ $task->title }}"><svg class="ic"><use href="#i-check-circle"/></svg></a>
                            <a href="{{ route('tasks.edit', $task) }}" class="icon-action" title="تعديل المهمة" aria-label="تعديل {{ $task->title }}"><svg class="ic"><use href="#i-edit"/></svg></a>
                            <form method="POST" action="{{ route('tasks.destroy', $task) }}" data-confirm="هل تريد حذف المهمة «{{ $task->title }}» وكل تسليماتها وتعليقاتها؟">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="icon-action danger" title="حذف المهمة" aria-label="حذف {{ $task->title }}"><svg class="ic"><use href="#i-trash"/></svg></button>
                            </form>
                        </span>
                    </div>
                @endforeach
            </div>
            {{ $tasks->links() }}
        @endif
    </div>
@endsection
