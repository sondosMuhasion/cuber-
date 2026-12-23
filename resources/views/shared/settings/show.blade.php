@extends('parent')

@section('title', 'الإعدادات والمظهر')

@section('content')
    <div class="welcome">
        <div>
            <h2>الإعدادات والمظهر</h2>
            <p>تحكم في مظهر المنصة (الفاتح / الداكن) وغيّر كلمة السر الخاصة بحسابك.</p>
        </div>
    </div>

    <div class="grid-main">
        <div class="stack">
            {{-- المظهر --}}
            <div class="panel">
                <div class="panel-head">
                    <h2>مظهر المنصة</h2>
                    <span class="sub">يُحفظ في متصفحك الحالي</span>
                </div>
                <div class="settings-theme">
                    <div class="flex-row">
                        <span class="task-mark"><svg class="ic"><use href="#i-moon"/></svg></span>
                        <div>
                            <b>الوضع الحالي: <span data-theme-label>فاتح</span></b>
                            <div class="sub">بدّل بين الوضع الفاتح والداكن حسب راحتك — يُطبَّق فوراً على كل صفحات المنصة في هذا المتصفح.</div>
                        </div>
                    </div>
                    <button type="button" class="btn btn-dark btn-sm" data-theme-toggle aria-pressed="false">التبديل إلى الوضع الداكن</button>
                </div>
                <p class="note mb-0 mt-16">
                    <svg class="ic" style="width:13px;height:13px"><use href="#i-info"/></svg>
                    اختيار المظهر يُخزَّن محلياً في هذا الجهاز فقط، لذلك قد يختلف من جهاز لآخر.
                </p>
            </div>

            {{-- كلمة السر --}}
            <div class="panel">
                <div class="panel-head">
                    <h2>تغيير كلمة السر</h2>
                    <span class="sub">8 أحرف على الأقل</span>
                </div>

                <form method="POST" action="{{ route('settings.password') }}" class="form-grid">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label for="current_password" class="field-label">كلمة السر الحالية <span class="req">*</span></label>
                        <input type="password" id="current_password" name="current_password" class="input" autocomplete="current-password" placeholder="أدخل كلمة السر الحالية" required>
                        @error('current_password')<p class="form-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="form-grid-2 form-grid">
                        <div class="form-group">
                            <label for="password" class="field-label">كلمة السر الجديدة <span class="req">*</span></label>
                            <input type="password" id="password" name="password" class="input" autocomplete="new-password" placeholder="8 أحرف على الأقل" required>
                            @error('password')<p class="form-error">{{ $message }}</p>@enderror
                        </div>
                        <div class="form-group">
                            <label for="password_confirmation" class="field-label">تأكيد كلمة السر الجديدة <span class="req">*</span></label>
                            <input type="password" id="password_confirmation" name="password_confirmation" class="input" autocomplete="new-password" placeholder="أعد كتابة كلمة السر الجديدة" required>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary"><svg class="ic"><use href="#i-lock"/></svg>تحديث كلمة السر</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="stack">
            <div class="panel">
                <div class="panel-head"><h3>حسابي</h3></div>
                <div class="flex-row">
                    @include('partials.avatar', ['user' => auth()->user(), 'class' => 'avatar-lg'])
                    <div>
                        <div class="team-name">{{ auth()->user()->name }}</div>
                        <div class="sub">{{ auth()->user()->roleLabel() }} · {{ auth()->user()->identifier }}</div>
                    </div>
                </div>
                <hr class="divider">
                <div class="stack" style="gap:8px">
                    <a href="{{ route('profile.show') }}" class="btn btn-ghost btn-sm btn-block" style="margin-top:0"><svg class="ic"><use href="#i-user"/></svg>عرض الملف الشخصي</a>
                    <a href="{{ route('profile.edit') }}" class="btn btn-ghost btn-sm btn-block" style="margin-top:0"><svg class="ic"><use href="#i-edit"/></svg>تعديل البيانات الشخصية</a>
                    <a href="{{ route('notifications.index') }}" class="btn btn-ghost btn-sm btn-block" style="margin-top:0"><svg class="ic"><use href="#i-bell"/></svg>الإشعارات</a>
                </div>
            </div>

            <div class="panel">
                <div class="panel-head"><h3>نصائح الأمان</h3></div>
                <div class="decision">
                    <b>كلمة سر قوية</b>
                    <p>استخدم مزيجاً من الأحرف والأرقام والرموز، ولا تشارك كلمة السر مع أي شخص.</p>
                </div>
                <div class="decision">
                    <b>تسجيل الخروج</b>
                    <p>عند استخدام جهاز مشترك، سجّل الخروج من قائمة حسابك في الأعلى بعد الانتهاء.</p>
                </div>
            </div>
        </div>
    </div>
@endsection
