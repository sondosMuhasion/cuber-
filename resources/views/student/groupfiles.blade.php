@extends('layouts.app')

@section('title', 'ملفات الفريق')

@section('content')
    <div class="welcome">
        <div>
            <h2>ملفات الفريق</h2>
            <p>مساحة مشتركة لحفظ وثائق المشروع وإصداراته بين أعضاء الفريق والمشرف.</p>
        </div>
        @if ($team)
            <span class="pill done">{{ $team->name }}</span>
        @endif
    </div>

    @if (! $team)
        <div class="panel">
            <div class="empty">
                <svg class="ic"><use href="#i-folder"/></svg>
                <b>لم يتم تعيينك في فريق بعد</b>
                <p>ستتمكن من رفع ملفات المشروع ومشاركتها مع فريقك فور إضافتك إلى الفريق.</p>
            </div>
        </div>
    @else
        <div class="grid-main">
            <div class="panel">
                <div class="panel-head">
                    <h3>مستندات الفريق</h3>
                    <span class="sub">{{ $files->count() }} ملف</span>
                </div>

                @if ($files->isEmpty())
                    <div class="empty">
                        <svg class="ic"><use href="#i-folder-open"/></svg>
                        <b>لا توجد ملفات بعد</b>
                        <p>ارفع أول ملف للفريق (مقترح المشروع، خطة العمل، التصاميم...) ليظهر لجميع الأعضاء والمشرف.</p>
                    </div>
                @else
                    <div class="task-list">
                        @foreach ($files as $file)
                            @php $canDelete = auth()->user()->can('delete', $file); @endphp
                            <div class="task">
                                <span class="task-mark"><svg class="ic"><use href="#{{ in_array(strtolower(pathinfo($file->original_name, PATHINFO_EXTENSION)), ['png','jpg','jpeg','webp','gif']) ? 'i-image' : 'i-file-text' }}"/></svg></span>
                                <span class="task-info">
                                    <b>{{ $file->original_name }}</b>
                                    <small>رفعه {{ $file->uploader?->name }} · {{ injaz_date($file->created_at, true) }} · {{ $file->sizeForHumans() }}</small>
                                </span>
                                <span class="actions">
                                    <a href="{{ route('downloads.team-file', $file) }}" class="icon-action" title="تنزيل الملف" aria-label="تنزيل {{ $file->original_name }}">
                                        <svg class="ic"><use href="#i-download"/></svg>
                                    </a>
                                    @if ($canDelete)
                                        <form method="POST" action="{{ route('student.files.destroy', $file) }}" data-confirm="هل تريد حذف الملف «{{ $file->original_name }}» من ملفات الفريق؟">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="icon-action danger" title="حذف الملف" aria-label="حذف {{ $file->original_name }}">
                                                <svg class="ic"><use href="#i-trash"/></svg>
                                            </button>
                                        </form>
                                    @endif
                                </span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="stack">
                <div class="panel">
                    <div class="panel-head">
                        <h3>رفع ملف جديد</h3>
                        <span class="sub">يظهر لجميع أعضاء الفريق</span>
                    </div>
                    <form method="POST" action="{{ route('student.files.store') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="upload-box">
                            <svg class="ic"><use href="#i-upload"/></svg><br>
                            <b>اختر ملفاً من جهازك</b><br>
                            <small>PDF · DOCX · PPTX · XLSX · ZIP · صور — حتى {{ (int) round(config('injaz.max_upload_kb') / 1024) }} ميجابايت</small><br>
                            <input type="file" name="file" data-file-target="teamFileName" aria-label="اختيار ملف الفريق" required>
                            <div id="teamFileName" class="file-name"></div>
                            @error('file')<p class="form-error mt-8">{{ $message }}</p>@enderror
                        </div>
                        <button type="submit" class="btn btn-primary btn-block"><svg class="ic"><use href="#i-upload"/></svg>رفع إلى ملفات الفريق</button>
                    </form>
                </div>

                <div class="panel">
                    <div class="panel-head"><h3>ملاحظة</h3></div>
                    <p class="text-sm text-mute" style="line-height:1.8">
                        ملفات الفريق يراها أعضاء الفريق والدكتور المشرف فقط. لحفظ ملفاتك الشخصية (مثل السيرة الذاتية أو ملاحظاتك الخاصة) استخدم صفحة
                        <a href="{{ route('student.private-files.index') }}" class="ghost-link">الملفات الخاصة</a>.
                    </p>
                </div>
            </div>
        </div>
    @endif
@endsection
