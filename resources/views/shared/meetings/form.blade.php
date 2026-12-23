@extends('parent')

@section('title', $meeting->exists ? 'تعديل اللقاء' : 'لقاء جديد')

@php
    $isEdit = $meeting->exists;
    $isAdmin = auth()->user()->isAdmin();
    $currentTeamId = (string) old('team_id', $selectedTeamId ?? $meeting->team_id);
    $formAction = $isEdit ? route('meetings.update', $meeting) : route('meetings.store');
@endphp

@section('content')
    <div>
        <a href="{{ route('meetings.index') }}" class="back-link"><svg class="ic"><use href="#i-chevron-right"/></svg> العودة إلى اللقاءات</a>
    </div>

    <div class="welcome">
        <div>
            <h2>{{ $isEdit ? 'تعديل اللقاء' : 'إضافة لقاء جديد' }}</h2>
            <p>حدد عنوان اللقاء وموعده والمكان أو رابط الاجتماع، والفئة المستهدفة. سيتم إشعار المستهدفين تلقائياً.</p>
        </div>
    </div>

    <div class="grid-main">
        <div class="panel">
            <form method="POST" action="{{ $formAction }}" class="form-grid">
                @csrf
                @if ($isEdit)
                    @method('PUT')
                @endif

                <div class="form-grid-2 form-grid">
                    <div class="form-group full">
                        <label for="title" class="field-label">عنوان اللقاء <span class="req">*</span></label>
                        <input type="text" id="title" name="title" class="input" value="{{ old('title', $meeting->title) }}" maxlength="255" placeholder="مثال: مراجعة تقدم المشروع — النموذج الأولي" required>
                        @error('title')<p class="form-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="form-group">
                        <label for="scheduled_at" class="field-label">موعد اللقاء <span class="req">*</span></label>
                        <input type="datetime-local" id="scheduled_at" name="scheduled_at" class="input" value="{{ old('scheduled_at', injaz_datetime_input($meeting->scheduled_at)) }}" required>
                        @error('scheduled_at')<p class="form-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="form-group">
                        <label for="location" class="field-label">المكان أو رابط الاجتماع</label>
                        <input type="text" id="location" name="location" class="input" value="{{ old('location', $meeting->location) }}" maxlength="255" placeholder="مثال: قاعة مشاريع التخرج · مبنى الحاسوب أو رابط Zoom">
                        @error('location')<p class="form-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="form-group full">
                        <label for="team_id" class="field-label">الفئة المستهدفة</label>
                        <select id="team_id" name="team_id" class="select">
                            <option value="">
                                {{ $isAdmin ? 'جميع الطلاب والدكاترة (لقاء عام)' : 'جميع فرقي (كل الفرق التي أشرف عليها)' }}
                            </option>
                            @foreach ($teams as $team)
                                <option value="{{ $team->id }}" {{ $currentTeamId === (string) $team->id ? 'selected' : '' }}>فريق {{ $team->name }}</option>
                            @endforeach
                        </select>
                        <p class="field-hint">
                            @if ($isAdmin)
                                بدون تحديد فريق يُوجَّه اللقاء لجميع الطلاب والدكاترة، ومع تحديد فريق يظهر لطلاب الفريق ودكتوره المشرف فقط.
                            @else
                                بدون تحديد فريق يُوجَّه اللقاء لجميع طلاب فرقك، ومع تحديد فريق يظهر لطلاب ذلك الفريق فقط.
                            @endif
                        </p>
                        @error('team_id')<p class="form-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="form-group full">
                        <label for="description" class="field-label">تفاصيل اللقاء</label>
                        <textarea id="description" name="description" class="textarea" rows="4" maxlength="3000" placeholder="جدول الأعمال، ما يجب على الطلاب تجهيزه قبل اللقاء...">{{ old('description', $meeting->description) }}</textarea>
                        @error('description')<p class="form-error">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <svg class="ic"><use href="#i-calendar-check"/></svg>{{ $isEdit ? 'حفظ التعديلات' : 'إضافة اللقاء وإشعار المستهدفين' }}
                    </button>
                    <a href="{{ route('meetings.index') }}" class="btn btn-ghost">إلغاء</a>
                </div>
            </form>
        </div>

        <div class="stack">
            <div class="panel">
                <div class="panel-head"><h3>إرشادات</h3></div>
                <div class="decision">
                    <b>موعد واضح</b>
                    <p>يظهر التاريخ والوقت بالعربية (اليوم والتاريخ والساعة) في صفحات الطلاب.</p>
                </div>
                <div class="decision">
                    <b>مكان أو رابط</b>
                    <p>يمكنك كتابة قاعة الاجتماع أو رابط اجتماع مرئي (Zoom / Teams / Meet).</p>
                </div>
                @if ($isEdit)
                    <div class="kv-list mt-16">
                        <div class="kv"><span>أنشأه</span><b>{{ $meeting->author?->name }}</b></div>
                        <div class="kv"><span>تاريخ الإنشاء</span><b>{{ injaz_date($meeting->created_at, true) }}</b></div>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
