@extends('parent')

@section('title', 'تعديل الملف الشخصي')

@php
    $statuses = config('injaz.marital_statuses');
    $socials = [
        'facebook' => ['label' => 'فيسبوك', 'placeholder' => 'https://facebook.com/username'],
        'instagram' => ['label' => 'إنستغرام', 'placeholder' => 'https://instagram.com/username'],
        'linkedin' => ['label' => 'لينكدإن', 'placeholder' => 'https://linkedin.com/in/username'],
        'github' => ['label' => 'جيت هب', 'placeholder' => 'https://github.com/username'],
        'twitter' => ['label' => 'X (تويتر)', 'placeholder' => 'https://x.com/username'],
    ];
@endphp

@section('content')
    <div>
        <a href="{{ route('profile.show') }}" class="back-link"><svg class="ic"><use href="#i-chevron-right"/></svg> العودة إلى الملف الشخصي</a>
    </div>

    <div class="welcome">
        <div>
            <h2>تعديل الملف الشخصي</h2>
            <p>يمكنك تعديل الصورة الشخصية ومكان السكن الحالي والحالة الاجتماعية ورقم التواصل وحسابات التواصل الاجتماعي فقط.</p>
        </div>
    </div>

    <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="grid-main">
            <div class="stack">
                {{-- البيانات الشخصية المسموح بتعديلها --}}
                <div class="panel">
                    <div class="panel-head">
                        <h3>البيانات الشخصية</h3>
                        <span class="pill done">قابلة للتعديل</span>
                    </div>

                    <div class="form-grid form-grid-2">
                        <div class="form-group">
                            <label for="phone" class="field-label">رقم التواصل</label>
                            <input type="text" id="phone" name="phone" class="input" value="{{ old('phone', $user->phone) }}" maxlength="30" placeholder="مثال: 0599000000" dir="ltr">
                            @error('phone')<p class="form-error">{{ $message }}</p>@enderror
                        </div>
                        

                        <div class="form-group">
                            <label for="housing_location" class="field-label">مكان السكن الحالي</label>
                            <input type="text" id="housing_location" name="housing_location" class="input" value="{{ old('housing_location', $user->housing_location) }}" maxlength="255" placeholder="مثال: غزة — الرمال">
                            @error('housing_location')<p class="form-error">{{ $message }}</p>@enderror
                        </div>

                        <div class="form-group">
                            <label for="marital_status" class="field-label">الحالة الاجتماعية</label>
                            <select id="marital_status" name="marital_status" class="select">
                                <option value="">— غير محددة —</option>
                                @foreach ($statuses as $status)
                                    <option value="{{ $status }}" {{ old('marital_status', $user->marital_status) === $status ? 'selected' : '' }}>{{ $status }}</option>
                                @endforeach
                            </select>
                            @error('marital_status')<p class="form-error">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </div>

                {{-- حسابات التواصل الاجتماعي --}}
                <div class="panel">
                    <div class="panel-head">
                        <h3>حسابات التواصل الاجتماعي</h3>
                        <span class="sub">كلها اختيارية — اتركها فارغة لإخفائها من ملفك</span>
                    </div>

                    <div class="form-grid form-grid-2">
                        @foreach ($socials as $field => $meta)
                            <div class="form-group">
                                <label for="{{ $field }}" class="field-label">{{ $meta['label'] }}</label>
                                <input type="url" id="{{ $field }}" name="{{ $field }}" class="input" value="{{ old($field, $user->{$field}) }}" maxlength="255" placeholder="{{ $meta['placeholder'] }}" dir="ltr">
                                @error($field)<p class="form-error">{{ $message }}</p>@enderror
                            </div>
                        @endforeach
                    </div>
                    <p class="field-hint mt-8">يمكنك كتابة الرابط بدون <code>https://</code> وسيُضاف تلقائياً عند الحفظ.</p>
                </div>

                {{-- البيانات الأكاديمية (للقراءة فقط) --}}
                <div class="panel">
                    <div class="panel-head">
                        <h3>البيانات الأكاديمية</h3>
                        <span class="pill no-dot idle"><svg class="ic" style="width:12px;height:12px"><use href="#i-lock"/></svg> للقراءة فقط</span>
                    </div>

                    <div class="profile-fields" style="margin:0">

                        <div><small>{{ $user->identifierLabel() }}</small><b>{{ $user->identifier }}</b></div>
                        <div><small>البريد الإلكتروني</small><b dir="ltr">{{ $user->email ?: '—' }}</b></div>
                        <div><small>الدور في المنصة</small><b>{{ $user->roleLabel() }}</b></div>
                        <div><small>القسم / التخصص</small><b>{{ $user->department ?: '—' }}</b></div>
                        @if ($user->isStudent())
                            <div><small>الفريق</small><b>{{ $user->team?->name ?? 'لم يتم تعيينك في فريق بعد' }}</b></div>
                            <div><small>الدكتور المشرف</small><b>{{ $user->team?->supervisor?->name ?? '—' }}</b></div>
                        @elseif ($user->isDoctor())
                            <div><small>الفرق تحت الإشراف</small><b>{{ $user->supervisedTeams()->count() }} فريق</b></div>
                        @endif
                    </div>

                    <p class="note mb-0 mt-16">
                        <svg class="ic" style="width:13px;height:13px"><use href="#i-lock"/></svg>
                        لا يمكنك تعديل هذه البيانات من هنا. لتغيير الاسم أو الرقم الجامعي أو البريد أو الفريق تواصل مع مشرف النظام.
                    </p>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary"><svg class="ic"><use href="#i-check"/></svg>حفظ التعديلات</button>
                    <a href="{{ route('profile.show') }}" class="btn btn-ghost">إلغاء</a>
                </div>
            </div>

            <div class="stack">
                {{-- الصورة الشخصية --}}
                <div class="panel">
                    <div class="panel-head">
                        <h3>الصورة الشخصية</h3>
                        <span class="sub">حتى 2 ميجابايت</span>
                    </div>
                    <div class="text-center" style="padding:8px 0 16px">
                        @include('partials.avatar', ['user' => $user, 'class' => 'avatar-xl'])
                    </div>
                    <div class="upload-box">
                        <svg class="ic"><use href="#i-upload"/></svg><br>
                        <b>اختر صورة جديدة من جهازك</b><br>
                        <small>JPG · PNG · WEBP — حتى 2 ميجابايت</small><br>
                        <input type="file" name="avatar" accept="image/jpeg,image/png,image/webp" data-file-target="avatarFileName" aria-label="اختيار الصورة الشخصية">
                        <div id="avatarFileName" class="file-name"></div>
                        @error('avatar')<p class="form-error mt-8">{{ $message }}</p>@enderror
                    </div>
                    @if ($user->avatarUrl())
                        <label class="form-check mt-16">
                            <input type="checkbox" name="remove_avatar" value="1" {{ old('remove_avatar') ? 'checked' : '' }}>
                            <span>حذف الصورة الحالية والعودة إلى الحرف الأول من الاسم</span>
                        </label>
                    @endif
                    <p class="note mb-0">إذا اخترت صورة جديدة مع تحديد خيار الحذف، ستُعتمد الصورة الجديدة.</p>
                </div>

                <div class="panel">
                    <div class="panel-head"><h3>ملاحظة الخصوصية</h3></div>
                    <p class="text-sm text-mute" style="line-height:1.8;margin:0">
                        بياناتك الشخصية (السكن، الحالة الاجتماعية، الهاتف، حسابات التواصل) تظهر لزملائك في الفريق وللدكتور المشرف وإدارة المنصة فقط عند فتح ملفك الشخصي، ولا يمكن لأي مستخدم خارج المنصة الوصول إليها.
                    </p>
                </div>
            </div>
        </div>
    </form>
@endsection
