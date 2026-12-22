@extends('layouts.app')

@section('title', 'إعلانات المشرف')

@section('content')
    <div class="welcome">
        <div>
            <h2>إعلانات المشرف</h2>
            <p>كل إعلانات الدكتور المشرف وإعلانات إدارة المنصة الموجهة لفريقك. اضغط على أي إعلان لقراءته والتعليق عليه.</p>
        </div>
    </div>

    <div class="panel">
        <div class="panel-head">
            <h3>آخر الإعلانات</h3>
            <span class="sub">{{ $announcements->total() }} إعلان</span>
        </div>

        @if ($announcements->isEmpty())
            <div class="empty">
                <svg class="ic"><use href="#i-megaphone"/></svg>
                <b>لا توجد إعلانات بعد</b>
                <p>عند نشر الدكتور المشرف أو إدارة المنصة أي إعلان يخص فريقك، سيظهر هنا مباشرة.</p>
            </div>
        @else
            @foreach ($announcements as $announcement)
                <a class="announcement" href="{{ route('student.announcements.show', $announcement) }}">
                    <div class="flex-row" style="margin-bottom:4px">
                        <span class="pill no-dot info">{{ $announcement->audienceLabel() }}</span>
                        @if ($announcement->author?->isAdmin())
                            <span class="pill no-dot soon">إدارة المنصة</span>
                        @endif
                    </div>
                    <b>{{ $announcement->title }}</b>
                    <p>{{ $announcement->excerpt(170) }}</p>
                    <span class="ann-meta">{{ $announcement->author?->name }} · {{ injaz_date($announcement->created_at, true) }} · {{ $announcement->comments_count }} تعليق</span>
                </a>
            @endforeach

            {{ $announcements->links() }}
        @endif
    </div>
@endsection
