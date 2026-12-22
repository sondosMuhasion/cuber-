@extends('layouts.app')

@section('title', $announcement->title)

@section('content')
    <div>
        <a href="{{ route('student.announcements.index') }}" class="back-link"><svg class="ic"><use href="#i-chevron-right"/></svg> العودة إلى الإعلانات</a>
    </div>

    <div class="welcome">
        <div>
            <h2>{{ $announcement->title }}</h2>
            <p>نشرها {{ $announcement->author?->name }} · {{ injaz_date($announcement->created_at, true, true) }}</p>
        </div>
        <div class="welcome-actions">
            <span class="pill no-dot info">{{ $announcement->audienceLabel() }}</span>
        </div>
    </div>

    <div class="panel">
        <div class="flex-row" style="margin-bottom:16px">
            @include('partials.avatar', ['user' => $announcement->author, 'class' => 'avatar-sm'])
            <div style="flex:1;min-width:160px">
                <div class="text-bold text-ink" style="font-size:15px">
                    @if ($announcement->author && $announcement->author->id !== auth()->id())
                        <a href="{{ route('users.show', $announcement->author) }}" style="color:inherit;text-decoration:none">{{ $announcement->author->name }}</a>
                    @else
                        {{ $announcement->author?->name }}
                    @endif
                </div>
                <div class="sub">{{ $announcement->author?->roleLabel() }}@if ($announcement->author?->department) · {{ $announcement->author->department }}@endif</div>
            </div>
            <span class="sub">{{ injaz_date($announcement->created_at, true) }}</span>
        </div>

        <div class="decision" style="margin:0">
            <p class="pre-line" style="font-size:16px;line-height:1.95;color:var(--body-c);margin:0">{{ $announcement->body }}</p>
        </div>

        @if ($announcement->team)
            <p class="note mb-0">الفئة المستهدفة: فريق {{ $announcement->team->name }}</p>
        @endif
    </div>

    @include('partials.comments', [
        'comments' => $announcement->comments,
        'action' => route('announcements.comments.store', $announcement),
        'deleteRoute' => 'announcements.comments.destroy',
    ])
@endsection
