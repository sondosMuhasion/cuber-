@extends('parent')

@section('title', 'الإعلانات')

@php $user = auth()->user(); @endphp

@section('content')
    <div class="welcome">
        <div>
            <h2>الإعلانات</h2>
            <p>
                @if ($user->isAdmin())
                    انشر إعلانات عامة لجميع المستخدمين أو لفريق محدد، وتابع تعليقات الطلاب.
                @else
                    انشر الإعلانات لجميع فرقك أو لفريق محدد، وتابع تعليقات الطلاب عليها.
                @endif
            </p>
        </div>
        <div class="welcome-actions">
            <a href="{{ route('announcements.create') }}" class="btn btn-primary btn-sm"><svg class="ic"><use href="#i-plus"/></svg>إعلان جديد</a>
        </div>
    </div>

    <div class="panel">
        <div class="panel-head">
            <h3>الإعلانات المنشورة</h3>
            <span class="sub">{{ $announcements->total() }} إعلان</span>
        </div>

        @if ($announcements->isEmpty())
            <div class="empty">
                <svg class="ic"><use href="#i-megaphone"/></svg>
                <b>لا توجد إعلانات</b>
                <p>انشر أول إعلان لإعلام طلابك بالتحديثات والملاحظات المهمة.</p>
                <a href="{{ route('announcements.create') }}" class="btn btn-primary btn-sm"><svg class="ic"><use href="#i-plus"/></svg>إعلان جديد</a>
            </div>
        @else
            <div class="task-list">
                @foreach ($announcements as $announcement)
                    @php $canManage = $user->can('manage', $announcement); @endphp
                    <div class="task">
                        <span class="task-mark"><svg class="ic"><use href="#i-megaphone"/></svg></span>
                        <span class="task-info">
                            <b><a href="{{ route('announcements.show', $announcement) }}" style="color:inherit;text-decoration:none">{{ $announcement->title }}</a></b>
                            <small>{{ $announcement->author?->name }} · {{ injaz_date($announcement->created_at, true) }} · {{ $announcement->audienceLabel() }} · {{ $announcement->comments_count }} تعليق</small>
                        </span>
                        <span class="task-side">
                            @if ($announcement->author?->isAdmin())
                                <span class="pill no-dot soon">إدارة المنصة</span>
                            @else
                                <span class="pill no-dot done">دكتور</span>
                            @endif
                            <a href="{{ route('announcements.show', $announcement) }}" class="icon-action" title="عرض الإعلان" aria-label="عرض {{ $announcement->title }}"><svg class="ic"><use href="#i-eye"/></svg></a>
                            @if ($canManage)
                                <a href="{{ route('announcements.edit', $announcement) }}" class="icon-action" title="تعديل الإعلان" aria-label="تعديل {{ $announcement->title }}"><svg class="ic"><use href="#i-edit"/></svg></a>
                                <form method="POST" action="{{ route('announcements.destroy', $announcement) }}" data-confirm="هل تريد حذف الإعلان «{{ $announcement->title }}» وكل تعليقاته؟">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="icon-action danger" title="حذف الإعلان" aria-label="حذف {{ $announcement->title }}"><svg class="ic"><use href="#i-trash"/></svg></button>
                                </form>
                            @endif
                        </span>
                    </div>
                @endforeach
            </div>
            {{ $announcements->links() }}
        @endif
    </div>
@endsection
