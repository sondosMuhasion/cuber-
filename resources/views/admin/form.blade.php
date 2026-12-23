@extends('parent')

@section('title', $task->exists ? 'تعديل المهمة' : 'مهمة جديدة')

@php
    $isEdit = $task->exists;
    $currentTeamId = (int) old('team_id', $selectedTeamId ?? $task->team_id);
@endphp

@section('content')
    <div>
        <a href="{{ route('tasks.index') }}" class="back-link"><svg class="ic"><use href="#i-chevron-right"/></svg> العودة إلى المهام</a>
    </div>

    <div class="welcome">
        <div>
            <h2>{{ $isEdit ? 'تعديل المهمة' : 'إضافة مهمة جديدة' }}</h2>
            <p>حدد الفريق وعنوان المهمة والتعليمات وموعد التسليم والدرجة العظمى. سيتم إشعار طلاب الفريق تلقائياً.</p>
        </div>
    </div>

    <div class="grid-main">
        <div class="panel">
            <form method="POST" action="{{ $isEdit ? route('tasks.update', $task) : route('tasks.store') }}" enctype="multipart/form-data" class="form-grid">
                @csrf
                @if ($isEdit)
                    @method('PUT')
                @endif

                <div class="form-grid-2 form-grid">
                    <div class="form-group">
                        <label for="team_id" class="field-label">الفريق <span class="req">*</span></label>
                        <select id="team_id" name="team_id" class="select" required @disabled($isEdit)>
                            <option value="" disabled {{ $currentTeamId ? '' : 'selected' }}>— اختر الفريق —</option>
                            @foreach ($teams as $team)
                                <option value="{{ $team->id }}" {{ $currentTeamId === $team->id ? 'selected' : '' }}>
                                    {{ $team->name }} — {{ $team->project_title }}
                                </option>
                            @endforeach
                        </select>
                        @if ($isEdit)
                            <p class="field-hint">لا يمكن نقل المهمة إلى فريق آخر بعد إنشائها.</p>
                        @else
                            <p class="field-hint">تظهر فقط الفرق التي تشرف عليها@if (auth()->user()->isAdmin()) (جميع الفرق)@endif.</p>
                        @endif
                        @error('team_id')<p class="form-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="form-group">
                        <label for="title" class="field-label">عنوان المهمة <span class="req">*</span></label>
                        <input type="text" id="title" name="title" class="input" value="{{ old('title', $task->title) }}" maxlength="255" placeholder="مثال: تسليم الفصل الأول من التقرير" required>
                        @error('title')<p class="form-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="form-group">
                        <label for="due_date" class="field-label">موعد التسليم النهائي <span class="req">*</span></label>
                        <input type="datetime-local" id="due_date" name="due_date" class="input" value="{{ old('due_date', injaz_datetime_input($task->due_date)) }}" required>
                        @error('due_date')<p class="form-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="form-group">
                        <label for="max_score" class="field-label">الدرجة العظمى <span class="req">*</span></label>
                        <input type="number" id="max_score" name="max_score" class="input" value="{{ old('max_score', $task->max_score ?? 100) }}" min="1" max="100" step="1" required>
                        <p class="field-hint">من 1 إلى 100 درجة.</p>
                        @error('max_score')<p class="form-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="form-group full">
                        <label for="description" class="field-label">وصف المهمة والتعليمات</label>
                        <textarea id="description" name="description" class="textarea" rows="6" maxlength="5000" placeholder="اشرح المطلوب من الطلاب، والمخرجات المتوقعة، ومعايير التقييم...">{{ old('description', $task->description) }}</textarea>
                        @error('description')<p class="form-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="form-group full">
                        <label for="attachment" class="field-label">ملف مرفق مع المهمة (اختياري)</label>
                        <input type="file" id="attachment" name="attachment" class="input" style="padding:8px 10px;height:auto" data-file-target="attachmentFileName">
                        <div id="attachmentFileName" class="file-name"></div>
                        <p class="field-hint">قالب، نموذج، أو ملف توضيحي — الأنواع المسموحة: {{ str_replace(',', ' · ', config('injaz.allowed_extensions')) }} — حتى {{ (int) round(config('injaz.max_upload_kb') / 1024) }} ميجابايت.</p>
                        @error('attachment')<p class="form-error">{{ $message }}</p>@enderror

                        @if ($isEdit && $task->hasAttachment())
                            <div class="attachment-row mt-8">
                                <span class="task-mark"><svg class="ic"><use href="#i-file-text"/></svg></span>
                                <span class="task-info">
                                    <b>{{ $task->attachment_name }}</b>
                                    <small>الملف المرفق الحالي — اختيار ملف جديد سيستبدله</small>
                                </span>
                                <a href="{{ route('downloads.task-attachment', $task) }}" class="btn btn-ghost btn-sm"><svg class="ic"><use href="#i-download"/></svg>تنزيل</a>
                                <label class="form-check" style="margin-right:auto">
                                    <input type="checkbox" name="remove_attachment" value="1" {{ old('remove_attachment') ? 'checked' : '' }}>
                                    <span>حذف المرفق الحالي</span>
                                </label>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <svg class="ic"><use href="#i-check"/></svg>{{ $isEdit ? 'حفظ التعديلات' : 'إنشاء المهمة وإشعار الطلاب' }}
                    </button>
                    <a href="{{ $isEdit ? route('tasks.show', $task) : route('tasks.index') }}" class="btn btn-ghost">إلغاء</a>
                </div>
            </form>
        </div>

        <div class="stack">
            <div class="panel">
                <div class="panel-head"><h3>إرشادات سريعة</h3></div>
                <div class="decision">
                    <b>عنوان واضح</b>
                    <p>اجعل العنوان يوضح المطلوب بدقة، مثل: «تسليم الفصل الأول من التقرير».</p>
                </div>
                <div class="decision">
                    <b>تعليمات مفصلة</b>
                    <p>اذكر المخرجات المطلوبة وصيغة الملف ومعايير التقييم في وصف المهمة.</p>
                </div>
                <div class="decision">
                    <b>موعد واقعي</b>
                    <p>يظهر للطالب عدّاد بالأيام المتبقية، ويُسجَّل أي تسليم بعد الموعد كتسليم متأخر.</p>
                </div>
                @if (! $isEdit)
                    <p class="note mb-0">عند حفظ المهمة سيصل إشعار فوري لجميع طلاب الفريق المختار.</p>
                @endif
            </div>
        </div>
    </div>
@endsection
