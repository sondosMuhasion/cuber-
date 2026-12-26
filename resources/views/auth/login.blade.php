@extends('layouts.guest')

@section('title', 'تسجيل الدخول')
{{--
@php
    // أدوار تسجيل الدخول: لكل دور اسمه الظاهر وحقل المعرّف الخاص به
    $roleTabs = [
        'student' => ['label' => 'طالب', 'icon' => 'i-cap', 'field' => 'الرقم الجامعي', 'placeholder' => 'مثال: 20261001'],
        'doctor' => ['label' => 'دكتور', 'icon' => 'i-book', 'field' => 'الرقم الوظيفي', 'placeholder' => 'مثال: 1001'],
        'admin' => ['label' => 'مشرف', 'icon' => 'i-shield', 'field' => 'اسم المستخدم', 'placeholder' => 'مثال: admin'],
    ];

    // الدور المختار حالياً (افتراضياً: طالب) مع التأكد من أنه دور صالح
    $roleValue = old('role', 'student');
    if (! array_key_exists($roleValue, $roleTabs)) {
        $roleValue = 'student';
    }

    // شاشة البداية التمهيدية تظهر عند فتح الصفحة، ولا تظهر عند العودة بسبب خطأ في تسجيل الدخول
    $showSplash = ! $errors->any() && ! old('identifier');
@endphp --}}

@section('html-class', $showSplash ? 'splash-on' : '')

@section('content')
    @if ($showSplash)
        {{-- شاشة البداية: خلفية داكنة حيّة بتوهجات خضراء ومدارات وجزيئات، رمز وهالة في منتصف الشاشة بالضبط،
             واسم المنصة بخط الرقعة كبيراً وواضحاً فوقه بحركات ناعمة، وخط دودي مرن ينساب من يسار الشاشة
             ويبني الحلقة اللانهائية تحت قبعة التخرج ثم يكتمل الشعار، وتحته خط تحميل أنيق.
             عند الانتهاء يصغر الرمز ويطير إلى مكانه أعلى صفحة الدخول --}}
        <div class="splash splash-anim" id="splash" role="button" tabindex="0" aria-label="شاشة البداية — اضغط للتخطي">
            {{-- خلفية متحركة: هالات خضراء + شبكة نقطية خفيفة --}}
            <div class="splash-bg" aria-hidden="true">
                <span class="splash-aurora splash-aurora--a"></span>
                <span class="splash-aurora splash-aurora--b"></span>
                <span class="splash-aurora splash-aurora--c"></span>
                <span class="splash-grid"></span>
            </div>
            {{-- جزيئات ضوئية تطفو وتظهر ثم تتلاشى --}}
            <div class="splash-particles" aria-hidden="true">
                @for ($i = 0; $i < 18; $i++)
                    @php
                        $px = (($i * 37 + 9) % 92) + 4;
                        $py = (($i * 53 + 17) % 82) + 10;
                        $sz = [3, 4, 2, 5, 3, 2][$i % 6];
                        $delay = number_format((($i * 0.41) % 4.4), 2, '.', '');
                        $dur = number_format(3.8 + (($i * 7) % 9) * 0.42, 2, '.', '');
                        $rise = 80 + (($i * 29) % 130);
                        $dx = (($i % 2 === 0) ? 1 : -1) * (8 + ($i * 13) % 34);
                        $op = [0.9, 0.6, 0.45, 0.78][$i % 4];
                        $hue = ['#c3ee55', '#76b900', '#f1ffc4', '#9ad71c'][$i % 4];
                    @endphp
                    <i style="--x:{{ $px }}%;--y:{{ $py }}%;--s:{{ $sz }}px;--d:-{{ $delay }}s;--dur:{{ $dur }}s;--rise:{{ $rise }}px;--dx:{{ $dx }}px;--o:{{ $op }};--c:{{ $hue }}"></i>
                @endfor
            </div>

            <div class="splash-emblem">
                <span class="splash-brand">
                    <small class="splash-eyebrow"><i></i>منصة مشاريع التخرج<i></i></small>
                    <span class="brand-name">إنجاز</span>
                    <span class="splash-flourish" aria-hidden="true"><i></i><b></b><i></i></span>
                </span>

                {{-- مدارات زخرفية متحدة المركز حول الرمز (ثلاث حلقات بنسب متساوية) مع قوس ضوئي يدور على الحلقة الوسطى --}}
                <svg class="splash-rings" viewBox="0 0 344 344" aria-hidden="true" focusable="false">
                    <defs>
                        <linearGradient id="splashRingGrad" gradientUnits="userSpaceOnUse" x1="0" y1="0" x2="344" y2="0">
                            <stop offset="0%" stop-color="#f1ffc4" stop-opacity=".95"/>
                            <stop offset="48%" stop-color="#c3ee55" stop-opacity=".7"/>
                            <stop offset="100%" stop-color="#76b900" stop-opacity="0"/>
                        </linearGradient>
                    </defs>
                    {{-- الحلقة الداخلية: نقاط دقيقة تدور ببطء مع نقطتين مضيئتين --}}
                    <g class="rings-spin rings-spin--cw">
                        <circle class="ring ring--dash" cx="172" cy="172" r="196" pathLength="360"/>
                        <circle class="ring-node" cx="172" cy="-24" r="3.2"/>
                        <circle class="ring-node ring-node--soft" cx="172" cy="368" r="2.4"/>
                    </g>
                    {{-- الحلقة الوسطى: شرائط متقطعة + قوس ضوئي يدور عليها --}}
                    <g class="rings-spin rings-spin--ccw">
                        <circle class="ring ring--arcs" cx="172" cy="172" r="220" pathLength="360"/>
                    </g>
                    <g class="rings-spin rings-spin--comet">
                        <circle class="ring ring--comet" cx="172" cy="172" r="220" pathLength="360"/>
                    </g>
                    {{-- الحلقة الخارجية: خيط رفيع شبه شفاف مع نقطتين --}}
                    {{-- <g class="rings-spin rings-spin--cw rings-spin--slow">
                        <circle class="ring ring--faint" cx="172" cy="172" r="244"/>
                        <circle class="ring-node ring-node--tiny" cx="172" cy="-72" r="2.2"/>
                        <circle class="ring-node ring-node--tiny" cx="416" cy="172" r="1.6"/>
                    </g> --}}
                </svg>

                <img class="splash-logo" id="splashLogo" src="{{ asset('images/logo.png') }}"
                    alt="شعار إنجاز — منصة أتمتة مشاريع التخرج" width="344" height="344" draggable="false" fetchpriority="high">
                <img class="splash-shine" src="{{ asset('images/logo.png') }}" alt="" aria-hidden="true" draggable="false">

                {{-- طبقة الرسم المتحرك: خط دودي يبني الحلقة اللانهائية ثم يكتمل الشعار --}}
                <svg class="splash-fx" id="splashFx" viewBox="0 0 344 344" aria-hidden="true" focusable="false">
                    <defs>
                        <radialGradient id="splashHeadGrad" cx="50%" cy="50%" r="50%">
                            <stop offset="0%" stop-color="#ffffff"/>
                            <stop offset="42%" stop-color="#f4ffcc"/>
                            <stop offset="72%" stop-color="#b9e83a"/>
                            <stop offset="100%" stop-color="#76b900" stop-opacity="0"/>
                        </radialGradient>
                        <linearGradient id="splashDrawnGrad" gradientUnits="userSpaceOnUse" x1="20" y1="260" x2="324" y2="260">
                            <stop offset="0%" stop-color="#f4ffd9"/>
                            <stop offset="30%" stop-color="#ffffff"/>
                            <stop offset="58%" stop-color="#d7f77a"/>
                            <stop offset="82%" stop-color="#9ad71c"/>
                            <stop offset="100%" stop-color="#86c908"/>
                        </linearGradient>
                        <filter id="splashBlur" x="-35%" y="-35%" width="170%" height="170%">
                            <feGaussianBlur stdDeviation="3.4"/>
                        </filter>
                        <filter id="splashBlurSoft" x="-35%" y="-35%" width="170%" height="170%">
                            <feGaussianBlur stdDeviation="1.6"/>
                        </filter>
                    </defs>
                    {{-- نبضتان دائريتان متمركزتان على الرمز تنطلقان عند اكتماله --}}
                    <circle class="fx-burst fx-burst--a" cx="172" cy="172" r="170"/>
                    <circle class="fx-burst fx-burst--b" cx="172" cy="172" r="170"/>
                    {{-- الخط المرسوم (الحلقة اللانهائية) الذي يبقى بعد مرور الخط الدودي --}}
                    <g class="fx-drawn" id="splashDrawn">
                        <path class="fx-drawn-glow" id="splashDrawnGlow" pathLength="1" d="M21 261 C21.6 272.5 23.6 281 27.5 290 C31.4 299 37.5 305.9 45 311.5 C55 319 72 324 86 324 C104 324 122 311 134 300 C146 289 158 274 171.5 261.5 C178.5 253 187 244 197 233 C209 221 221 208.5 232 201.6 C240 197.7 250 196 260 196 C268 196.1 276 197.5 280 199.5"/>
                        <path class="fx-drawn-core" id="splashDrawnCore" pathLength="1" d="M21 261 C21.6 272.5 23.6 281 27.5 290 C31.4 299 37.5 305.9 45 311.5 C55 319 72 324 86 324 C104 324 122 311 134 300 C146 289 158 274 171.5 261.5 C178.5 253 187 244 197 233 C209 221 221 208.5 232 201.6 C240 197.7 250 196 260 196 C268 196.1 276 197.5 280 199.5"/>
                    </g>
                    {{-- الخط الدودي المتحرك
                    <g class="fx-worm" id="splashWorm">
                        <path class="fx-worm-glow" id="splashWormGlow" d=""/>
                        <g id="splashWormSlices"></g>
                        <g id="splashSparks"></g>
                        <circle class="fx-head-halo" id="splashHeadHalo" cx="0" cy="0" r="13"/>
                        <circle class="fx-head" id="splashHeadDot" cx="0" cy="0" r="5.4" fill="url(#splashHeadGrad)"/>
                    </g> --}}
                    <path class="fx-measure" id="splashWormPath" d="M21 261 C21.6 272.5 23.6 281 27.5 290 C31.4 299 37.5 305.9 45 311.5 C55 319 72 324 86 324 C104 324 122 311 134 300 C146 289 158 274 171.5 261.5 C178.5 253 187 244 197 233 C209 221 221 208.5 232 201.6 C240 197.7 250 196 260 196 C268 196.1 276 197.5 280 199.5"/>
                </svg>

                {{-- خط التحميل أسفل الرمز: خط أنيق يمتلئ تدريجياً مع سطر توضيحي خفيف (بدون عداد) --}}
                <div class="splash-loader">
                    <div class="loading-line" role="progressbar" aria-label="جارٍ التحميل" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0">
                        <i id="splashBar"></i>
                    </div>
                    <div class="splash-caption" aria-hidden="true">
                        <span class="splash-caption-dots"><i></i><i></i><i></i></span>
                        جارٍ تجهيز مساحتك الأكاديمية
                    </div>
                </div>
            </div>

            <div class="splash-meta splash-meta--bottom" aria-hidden="true">
                <span>{{ config('injaz.semester') }} · {{ config('injaz.academic_year') }}</span>
                <i class="splash-meta-sep"></i>
                {{-- <span class="splash-hint">اضغط في أي مكان للتخطي</span> --}}
            </div>
        </div>
        <noscript><style>.splash { display: none !important; } .splash-on .auth-page { opacity: 1 !important; }</style></noscript>
    @endif

    <div class="auth-page">
        {{-- الجانب التعريفي (يمين الصفحة) --}}
        <aside class="auth-showcase" aria-label="عن منصة إنجاز">
            <img class="auth-showcase-bg" src="{{ asset('images/hero/slide-1.jpg') }}" alt="">
            <a href="{{ route('login') }}" class="auth-brand">
                <img class="brand-emblem" src="{{ asset('images/logo.png') }}" alt="شعار إنجاز">
                <span class="brand-title">
                    <span class="brand-name">إنجاز</span>
                    <small>منصة مشاريع التخرج · UCAS</small>
                </span>
            </a>
            <div class="auth-showcase-copy">
                <span class="eyebrow">{{ config('injaz.semester') }} · {{ config('injaz.academic_year') }}</span>
                <h1>من أول خطوة… إلى لحظة الإنجاز</h1>
                <p>منصة أكاديمية موحّدة تنظّم رحلة مشروع التخرج: فريقك ومشرفك ومهامك وتسليماتك ولقاءاتك في مكان واحد.</p>
                <div class="auth-points">
                    <div class="auth-point"><svg class="ic"><use href="#i-check-circle"/></svg> متابعة المهام ورفع التسليمات إلكترونياً</div>
                    <div class="auth-point"><svg class="ic"><use href="#i-check-circle"/></svg> قروب تواصل مباشر بين الفريق والمشرف</div>
                    <div class="auth-point"><svg class="ic"><use href="#i-check-circle"/></svg> الإعلانات واللقاءات وملفات المشروع والدرجات</div>
                </div>
            </div>
            <div class="auth-showcase-foot">{{ config('injaz.college') }} · {{ config('injaz.tagline') }}</div>
        </aside>

        {{-- بطاقة تسجيل الدخول --}}
        <section class="auth-panel">
            <div class="auth-card">
                <div class="auth-card-head">
                    <div class="auth-mobile-brand">
                        <img class="brand-emblem" src="{{ asset('images/logo.png') }}" alt="شعار إنجاز">
                        <span class="brand-title">
                            <span class="brand-name">إنجاز</span>
                        </span>
                    </div>
                    <h2>تسجيل الدخول</h2>
                    <p>اختر دورك ثم أدخل بياناتك للوصول إلى مساحتك الخاصة على المنصة.</p>
                </div>

                <form method="POST" action="{{ route('login.attempt') }}" data-login-form novalidate>
                    @csrf
                    <input type="hidden" name="role" value="{{ $roleValue }}" data-role-input>

                    {{-- تبويبات الأدوار --}}
                    <div class="role-tabs" role="tablist" aria-label="اختيار الدور">
                        @foreach ($roleTabs as $value => $tab)
                            <button type="button" class="role-tab {{ $roleValue === $value ? 'active' : '' }}"
                                role="tab" aria-selected="{{ $roleValue === $value ? 'true' : 'false' }}"
                                data-role-tab data-role="{{ $value }}"
                                data-label="{{ $tab['field'] }}" data-placeholder="{{ $tab['placeholder'] }}">
                                <svg class="ic"><use href="#{{ $tab['icon'] }}"/></svg>{{ $tab['label'] }}
                            </button>
                        @endforeach
                    </div>

                    {{-- حقل المعرّف (يتغير عنوانه حسب الدور) --}}
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="identifier" class="field-label" data-identifier-label>{{ $roleTabs[$roleValue]['field'] }} <span class="req">*</span></label>
                            <input type="text" id="identifier" name="identifier" value="{{ old('identifier') }}"
                                class="input" placeholder="{{ $roleTabs[$roleValue]['placeholder'] }}"
                                data-identifier-input inputmode="{{ $roleValue === 'admin' ? 'text' : 'numeric' }}"
                                autocomplete="username" required autofocus>
                            @error('identifier')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="password" class="field-label">كلمة السر <span class="req">*</span></label>
                            <div class="password-wrap">
                                <input type="password" id="password" name="password" class="input" placeholder="أدخل كلمة السر"
                                    autocomplete="current-password" required>
                                <button type="button" class="password-toggle" data-toggle-password data-target="password" aria-label="إظهار كلمة السر">إظهار</button>
                            </div>
                            @error('password')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    @error('role')
                        <p class="form-error mt-8">{{ $message }}</p>
                    @enderror

                    <div class="flex-between mt-16">
                        <label class="form-check">
                            <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                            <span>تذكرني على هذا الجهاز</span>
                        </label>
                        <span class="sub">الدخول مخصص لطلبة ودكاترة ومشرفي المنصة</span>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block">
                        <svg class="ic"><use href="#i-logout"/></svg>
                        دخول إلى المنصة
                    </button>
                </form>

                {{-- حسابات تجريبية موجودة في قاعدة البيانات بعد تشغيل Seeders --}}
                <div class="demo-box">
                    <h3><svg class="ic"><use href="#i-info"/></svg> حسابات تجريبية للتجربة</h3>
                    <div class="demo-grid">
                        <div class="demo-item">
                            <span><b>طالب</b> · سندس محمود جميل محيسن</span>
                            <span><code>20261001</code> / <code>password</code></span>
                        </div>
                        <div class="demo-item">
                            <span><b>دكتور</b> ·د.محمد مشتهى</span>
                            <span><code>1001</code> / <code>password</code></span>
                        </div>
                        <div class="demo-item">
                            <span><b>مشرف النظام</b></span>
                            <span><code>admin</code> / <code>password</code></span>
                        </div>
                    </div>
                    <p class="note">كلمة السر لجميع الحسابات التجريبية هي <code>password</code>. اختر الدور المناسب قبل الدخول.</p>
                </div>
            </div>
        </section>
    </div>
@endsection
