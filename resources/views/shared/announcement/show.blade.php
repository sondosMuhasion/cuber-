@extends('parent')

@section('title', $announcement->title)

@php
    $user = auth()->user();
    $canManage = $user->can('manage', $announcement);
@endphp

@section('content')
    <div>
        <a href="{{ route('announcements.index') }}" class="back-link"><svg class="ic"><use href="#i-chevron-right"/></svg> العودة إلى الإعلانات</a>
    </div>

    <div class="welcome">
        <div>
            <h2>{{ $announcement->title }}</h2>
            <p>نشرها {{ $announcement->author?->name }} · {{ injaz_date($announcement->created_at, true, true) }} · {{ $announcement->audienceLabel() }}</p>
        </div>
        <div class="welcome-actions">
            <span class="pill no-dot info">{{ $announcement->audienceLabel() }}</span>
            @if ($canManage)
                <a href="{{ route('announcements.edit', $announcement) }}" class="btn btn-ghost btn-sm"><svg class="ic"><use href="#i-edit"/></svg>تعديل</a>
                <form method="POST" action="{{ route('announcements.destroy', $announcement) }}" data-confirm="هل تريد حذف الإعلان «{{ $announcement->title }}» وكل تعليقاته؟">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm"><svg class="ic"><use href="#i-trash"/></svg>حذف</button>
                </form>
            @endif
        </div>
    </div>

    <div class="panel">
        <div class="flex-row" style="margin-bottom:16px">
            @include('partials.avatar', ['user' => $announcement->author, 'class' => 'avatar-sm'])
            <div style="flex:1;min-width:160px">
                <div class="text-bold text-ink" style="font-size:15px">{{ $announcement->author?->name }}</div>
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
