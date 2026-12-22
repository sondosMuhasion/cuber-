@extends('layouts.app')

@section('title', 'اللقاءات')

@php $monthNames = config('injaz.months'); @endphp

@section('content')
    <div class="welcome">
        <div>
            <h2>اللقاءات والمناقشات</h2>
            <p>مواعيد لقاءات المشرف والمناقشات الخاصة بمشروع فريقك، واللقاءات العامة من إدارة المنصة.</p>
        </div>
    </div>

    <div class="grid-2">
        <div class="panel">
            <div class="panel-head">
                <h3>اللقاءات القادمة</h3>
                <span class="pill done">{{ $upcoming->count() }} لقاء</span>
            </div>
            @if ($upcoming->isEmpty())
                <div class="empty">
                    <svg class="ic"><use href="#i-calendar"/></svg>
                    <b>لا توجد لقاءات قادمة</b>
                    <p>عند تحديد المشرف لموعد لقاء جديد سيظهر هنا مع إشعار لك.</p>
                </div>
            @else
                @foreach ($upcoming as $meeting)
                    <div class="meeting">
                        <div class="datebox">{{ $meeting->scheduled_at->day }}<small>{{ $monthNames[(int) $meeting->scheduled_at->month] }}</small></div>
                        <div class="meeting-body">
                            <b>{{ $meeting->title }}</b>
                            <small><svg class="ic" style="width:13px;height:13px"><use href="#i-clock"/></svg> {{ injaz_date($meeting->scheduled_at, true, true) }}</small>
                            @if ($meeting->location)
                                <small><svg class="ic" style="width:13px;height:13px"><use href="#i-pin"/></svg> {{ $meeting->location }}</small>
                            @endif
                            @if ($meeting->description)
                                <small style="margin-top:6px;color:var(--body-c)">{{ $meeting->description }}</small>
                            @endif
                            <div class="flex-row mt-8">
                                <span class="pill no-dot idle">{{ $meeting->audienceLabel() }}</span>
                                <span class="sub">{{ $meeting->author?->name }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>

        <div class="panel">
            <div class="panel-head">
                <h3>اللقاءات السابقة</h3>
                <span class="sub">آخر 10 لقاءات</span>
            </div>
            @if ($past->isEmpty())
                <div class="empty">
                    <svg class="ic"><use href="#i-calendar-check"/></svg>
                    <b>لا توجد لقاءات سابقة</b>
                    <p>ستظهر هنا اللقاءات التي انتهى موعدها.</p>
                </div>
            @else
                @foreach ($past as $meeting)
                    <div class="meeting past">
                        <div class="datebox">{{ $meeting->scheduled_at->day }}<small>{{ $monthNames[(int) $meeting->scheduled_at->month] }}</small></div>
                        <div class="meeting-body">
                            <b>{{ $meeting->title }}</b>
                            <small>{{ injaz_date($meeting->scheduled_at, true, true) }}@if ($meeting->location) · {{ $meeting->location }}@endif</small>
                            <div class="flex-row mt-8">
                                <span class="pill no-dot idle">{{ $meeting->audienceLabel() }}</span>
                                <span class="sub">{{ $meeting->author?->name }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
    </div>
@endsection
