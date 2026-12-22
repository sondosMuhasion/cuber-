@extends('layouts.app')

@section('title', 'الملفات الخاصة')

@section('content')
    <div class="welcome">
        <div>
            <h2>الملفات الخاصة</h2>
            <p>ملفاتك الشخصية التي لا تظهر لبقية أعضاء الفريق — مثل السيرة الذاتية أو الملاحظات الخاصة.</p>
        </div>
    </div>

    <div class="grid-main">
        <div class="panel">
            <div class="panel-head">
                <h3>مساحتك الخاصة</h3>
                <span class="sub">{{ $files->count() }} ملف · خاصة بحسابك</span>
            </div>

            @if ($files->isEmpty())
                <div class="empty">
                    <svg class="ic"><use href="#i-lock"/></svg>
                    <b>لا توجد ملفات خاصة بعد</b>
                    <p>ارفع ملفاً شخصياً من النموذج المجاور ليظهر هنا بشكل خاص بحسابك فقط.</p>
                </div>
            @else
                <div class="task-list">
                    @foreach ($files as $file)
                        <div class="task">
                            <span class="task-mark"><svg class="ic"><use href="#i-file-text"/></svg></span>
                            <span class="task-info">
                                <b>{{ $file->original_name }}</b>
                                <small>تم الرفع: {{ injaz_date($file->created_at, true) }} · {{ $file->sizeForHumans() }}</small>
                            </span>
                            <span class="actions">
                                <a href="{{ route('downloads.private-file', $file) }}" class="icon-action" title="تنزيل الملف" aria-label="تنزيل {{ $file->original_name }}">
                                    <svg class="ic"><use href="#i-download"/></svg>
                                </a>
                                <form method="POST" action="{{ route('student.private-files.destroy', $file) }}" data-confirm="هل تريد حذف الملف «{{ $file->original_name }}» نهائياً؟">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="icon-action danger" title="حذف الملف" aria-label="حذف {{ $file->original_name }}">
                                        <svg class="ic"><use href="#i-trash"/></svg>
                                    </button>
                                </form>
                            </span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="stack">
            <div class="panel">
                <div class="panel-head">
                    <h3>إضافة ملف شخصي</h3>
                    <span class="sub">خاص بحسابك</span>
                </div>
                <form method="POST" action="{{ route('student.private-files.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="upload-box">
                        <svg class="ic"><use href="#i-upload"/></svg><br>
                        <b>اختر ملفاً من جهازك</b><br>
                        <small>PDF · DOCX · ZIP · صور — حتى {{ (int) round(config('injaz.max_upload_kb') / 1024) }} ميجابايت</small><br>
                        <input type="file" name="file" data-file-target="privateFileName" aria-label="اختيار ملف شخصي" required>
                        <div id="privateFileName" class="file-name"></div>
                        @error('file')<p class="form-error mt-8">{{ $message }}</p>@enderror
                    </div>
                    <button type="submit" class="btn btn-primary btn-block"><svg class="ic"><use href="#i-upload"/></svg>رفع الملف الخاص</button>
                </form>
            </div>

            <div class="panel">
                <div class="panel-head"><h3>تنبيه الخصوصية</h3></div>
                <div class="decision warn" style="margin:0">
                    <b>من يرى هذه الملفات؟</b>
                    <p>هذه الملفات مخزنة بشكل آمن ولا يمكن الوصول إليها إلا من حسابك، بالإضافة إلى مشرف النظام عند الحاجة الإدارية.</p>
                </div>
            </div>
        </div>
    </div>
@endsection
