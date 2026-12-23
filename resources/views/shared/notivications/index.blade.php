@extends('parent')

@section('title', 'الإشعارات')

@php
    $hasUnread = $notifications->contains(fn ($n) => $n->read_at === null);
@endphp

@section('content')
    <div class="welcome">
        <div>
            <h2>الإشعارات</h2>
            <p>آخر التحديثات المتعلقة بمهامك وإعلاناتك ولقاءاتك ودرجاتك وتعليقاتك.</p>
        </div>
        @if ($hasUnread)
            <div class="welcome-actions">
                <form method="POST" action="{{ route('notifications.readAll') }}">
                    @csrf
                    <button type="submit" class="btn btn-ghost btn-sm"><svg class="ic"><use href="#i-check"/></svg>تعليم الكل كمقروء</button>
                </form>
            </div>
        @endif
    </div>

    <div class="panel">
        <div class="panel-head">
            <h3>كل الإشعارات</h3>
            <span class="sub">{{ $notifications->total() }} إشعار{{ $hasUnread ? ' · توجد إشعارات غير مقروءة' : '' }}</span>
        </div>

        @if ($notifications->isEmpty())
            <div class="empty">
                <svg class="ic"><use href="#i-bell"/></svg>
                <b>لا توجد إشعارات بعد</b>
                <p>عند إضافة مهمة جديدة أو إعلان أو لقاء أو تصحيح تسليماتك، ستظهر الإشعارات هنا.</p>
            </div>
        @else
            @foreach ($notifications as $notification)
                <div class="notif-item {{ $notification->read_at === null ? 'unread' : '' }}">
                    <span class="notif-icon"><svg class="ic"><use href="#i-bell"/></svg></span>
                    <div class="notif-body">
                        <b>{{ $notification->title }}</b>
                        <p>{{ $notification->body }}</p>
                        <time>{{ injaz_date($notification->created_at, true, true) }}@if ($notification->read_at) · مقروء @endif</time>
                    </div>
                    <form method="POST" action="{{ route('notifications.read', $notification) }}">
                        @csrf
                        <button type="submit" class="btn btn-ghost btn-sm" title="فتح الإشعار">
                            {{ $notification->read_at === null ? 'فتح' : 'عرض' }}
                            <svg class="ic"><use href="#i-chevron-left"/></svg>
                        </button>
                    </form>
                </div>
            @endforeach

            {{ $notifications->links() }}
        @endif
    </div>
@endsection
