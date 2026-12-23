@extends('parent')

@section('title', $announcement->exists ? 'تعديل الإعلان' : 'إعلان جديد')

@php
    $isEdit = $announcement->exists;
    $isAdmin = auth()->user()->isAdmin();
    $currentTeamId = (string) old('team_id', $selectedTeamId ?? $announcement->team_id);
@endphp

@section('content')
    <div>
        <a href="{{ route('announcements.index') }}" class="back-link"><svg class="ic"><use href="#i-chevron-right"/></svg> العودة إلى الإعلانات</a>
    </div>

    <div class="welcome">
        <div>
            <h2>{{ $isEdit ? 'تعديل الإعلان' : 'نشر إعلان جديد' }}</h2>
            <p>اكتب عنوان الإعلان ونصه، وحدد الفئة المستهدفة. سيتم إشعار المستهدفين تلقائياً عند النشر.</p>
        </div>
    </div>

    <div class="grid-main">
        <div class="panel">
            <form method="POST" action="{{ $isEdit ? route('announcements.update', $announcement) : route('announcements.store') }}" class="form-grid">
                @csrf
                @if ($isEdit)
                    @method('PUT')
                @endif

                <div class="form-group">
                    <label for="team_id" class="field-label">الفئة المستهدفة</label>
                    <select id="team_id" name="team_id" class="select">
                        <option value="">
                            {{ $isAdmin ? 'جميع الطلاب والدكاترة (إعلان عام)' : 'جميع فرقي (كل الفرق التي أشرف عليها)' }}
                        </option>
                        @foreach ($teams as $team)
                            <option value="{{ $team->id }}" {{ $currentTeamId === (string) $team->id ? 'selected' : '' }}>فريق {{ $team->name }}</option>
                        @endforeach
                    </select>
                    <p class="field-hint">
                        @if ($isAdmin)
                            بدون تحديد فريق يصل الإعلان لجميع مستخدمي المنصة، ومع تحديد فريق يصل لطلاب الفريق ودكتوره المشرف فقط.
                        @else
                            بدون تحديد فريق يصل الإعلان لجميع طلاب فرقك، ومع تحديد فريق يصل لطلاب ذلك الفريق فقط.
                        @endif
                    </p>
                    @error('team_id')<p class="form-error">{{ $message }}</p>@enderror
                </div>

                <div class="form-group">
                    <label for="title" class="field-label">عنوان الإعلان <span class="req">*</span></label>
                    <input type="text" id="title" name="title" class="input" value="{{ old('title', $announcement->title) }}" maxlength="255" placeholder="مثال: تم اعتماد موعد اللقاء القادم" required>
                    @error('title')<p class="form-error">{{ $message }}</p>@enderror
                </div>

                <div class="form-group">
                    <label for="body" class="field-label">نص الإعلان <span class="req">*</span></label>
                    <textarea id="body" name="body" class="textarea" rows="8" maxlength="5000" placeholder="اكتب تفاصيل الإعلان والتعليمات المطلوبة من الطلاب..." required>{{ old('body', $announcement->body) }}</textarea>
                    @error('body')<p class="form-error">{{ $message }}</p>@enderror
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <svg class="ic"><use href="#i-megaphone"/></svg>{{ $isEdit ? 'حفظ التعديلات' : 'نشر الإعلان وإشعار المستهدفين' }}
                    </button>
                    <a href="{{ $isEdit ? route('announcements.show', $announcement) : route('announcements.index') }}" class="btn btn-ghost">إلغاء</a>
                </div>
            </form>
        </div>

        <div class="stack">
            <div class="panel">
                <div class="panel-head"><h3>من يستلم الإعلان؟</h3></div>
                @if ($isAdmin)
                    <div class="decision">
                        <b>إعلان عام</b>
                        <p>يظهر لجميع الطلاب والدكاترة في صفحات الإعلانات، مع إشعار للجميع.</p>
                    </div>
                    <div class="decision">
                        <b>إعلان لفريق محدد</b>
                        <p>يظهر لطلاب الفريق المختار ودكتوره المشرف، مع إشعار لهم.</p>
                    </div>
                @else
                    <div class="decision">
                        <b>إعلان لكل فرقي</b>
                        <p>يظهر لجميع الطلاب في الفرق التي تشرف عليها، مع إشعار لهم جميعاً.</p>
                    </div>
                    <div class="decision">
                        <b>إعلان لفريق محدد</b>
                        <p>يظهر لطلاب الفريق المختار فقط، مع إشعار لهم.</p>
                    </div>
                    <p class="note mb-0">الطلاب يستطيعون التعليق على الإعلان، وتصلك إشعارات بالتعليقات الجديدة.</p>
                @endif
            </div>
            @if ($isEdit)
                <div class="panel">
                    <div class="panel-head"><h3>معلومات</h3></div>
                    <div class="kv-list">
                        <div class="kv"><span>الكاتب</span><b>{{ $announcement->author?->name }}</b></div>
                        <div class="kv"><span>تاريخ النشر</span><b>{{ injaz_date($announcement->created_at, true) }}</b></div>
                        <div class="kv"><span>آخر تحديث</span><b>{{ injaz_date($announcement->updated_at, true) }}</b></div>
                        <div class="kv"><span>التعليقات</span><b>{{ $announcement->comments()->count() }}</b></div>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
