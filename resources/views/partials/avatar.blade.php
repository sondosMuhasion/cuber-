{{-- الصورة الرمزية للمستخدم: صورة مرفوعة أو الحرف الأول من الاسم.
     الاستخدام: @include('partials.avatar', ['user' => $someUser, 'class' => 'avatar-lg']) --}}
@php
    $avatarUser = $user ?? auth()->user();
    $avatarClass = $class ?? '';
@endphp
<span class="avatar {{ $avatarClass }}">@if ($avatarUser?->avatarUrl())<img src="{{ $avatarUser->avatarUrl() }}" alt="{{ $avatarUser->name }}">@else{{ $avatarUser?->initials() ?? '؟' }}@endif</span>
