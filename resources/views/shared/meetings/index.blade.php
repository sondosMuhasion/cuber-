@extends('parent')

@section('title', 'اللقاءات')

@php $monthNames = config('injaz.months'); @endphp

@section('content')
    <div class="welcome">
        <div>
            <h2>اللقاءات</h2>
            <p>حدد مواعيد اللقاءات لفرقك أو لقاءات عامة؛ تظهر للطلاب في صفحات اللقاءات مع إشعارات تلقائية.</p>
        </div>
        <div class="welcome-actions">
            <a href="{{ route('meetings.create') }}" class="btn btn-primary btn-sm"><svg class="ic"><use href="#i-plus"/></svg>لقاء جديد</a>
        </div>
    </div>

    @include('partials.calendar', ['calendar' => $calendar])

    <div class="panel">
        <div class="panel-head">
            <h3>جدول اللقاءات</h3>
            <span class="sub">{{ $meetings->total() }} لقاء</span>
        </div>

        @if ($meetings->isEmpty())
            <div class="empty">
                <svg class="ic"><use href="#i-calendar"/></svg>
                <b>لا توجد لقاءات</b>
                <p>أضف أول لقاء لتحديد موعد مع طلابك، وسيظهر في صفحة اللقاءات لديهم مع إشعار.</p>
                <a href="{{ route('meetings.create') }}" class="btn btn-primary btn-sm"><svg class="ic"><use href="#i-plus"/></svg>لقاء جديد</a>
            </div>
        @else
            @foreach ($meetings as $meeting)
                @php $canManage = auth()->user()->can('manage', $meeting); @endphp
                <div class="meeting {{ $meeting->scheduled_at->isPast() ? 'past' : '' }}" id="meeting-{{ $meeting->id }}">
                    <div class="datebox">{{ $meeting->scheduled_at->day }}<small>{{ $monthNames[(int) $meeting->scheduled_at->month] }}</small></div>
                    <div class="meeting-body">
                        <div class="flex-between">
                            <b>{{ $meeting->title }}</b>
                            <span class="actions">
                                <span class="pill {{ $meeting->isUpcoming() ? 'done' : 'idle' }}">{{ $meeting->isUpcoming() ? 'قادم' : 'منتهي' }}</span>
                                @if ($canManage)
                                    <a href="{{ route('meetings.edit', $meeting) }}" class="icon-action" title="تعديل اللقاء" aria-label="تعديل {{ $meeting->title }}"><svg class="ic"><use href="#i-edit"/></svg></a>
                                    <form method="POST" action="{{ route('meetings.destroy', $meeting) }}" data-confirm="هل تريد حذف اللقاء «{{ $meeting->title }}»؟">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="icon-action danger" title="حذف اللقاء" aria-label="حذف {{ $meeting->title }}"><svg class="ic"><use href="#i-trash"/></svg></button>
                                    </form>
                                @endif
                            </span>
                        </div>
                        <small><svg class="ic" style="width:13px;height:13px"><use href="#i-clock"/></svg> {{ injaz_date($meeting->scheduled_at, true, true) }}@if ($meeting->location) · <svg class="ic" style="width:13px;height:13px"><use href="#i-pin"/></svg> {{ $meeting->location }}@endif</small>
                        @if ($meeting->description)
                            <small style="color:var(--body-c);margin-top:6px">{{ $meeting->description }}</small>
                        @endif
                        <div class="flex-row mt-8">
                            <span class="pill no-dot info">{{ $meeting->audienceLabel() }}</span>
                            <span class="sub">{{ $meeting->author?->name }}</span>
                        </div>
                    </div>
                </div>
            @endforeach
            {{ $meetings->links() }}
        @endif
    </div>
@endsection
