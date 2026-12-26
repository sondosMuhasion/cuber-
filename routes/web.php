<?php

use Illuminate\Support\Facades\Route;

// الصفحة الرئيسية: تعرض صفحة تسجيل الدخول (القالب layouts.guest)
Route::get('/', function () {
    return view('auth.login');
})->name('login');

// نموذج الدخول يرسل إلى هنا: مؤقتاً نرجع المستخدم لصفحة الدخول برسالة واضحة
// (تسجيل الدخول الفعلي وباقي الصفحات تحتاج Controllers ومسارات لم تُبنَ بعد)
Route::post('/login', function () {
    return back()->withInput(request()->only('role', 'identifier'))->with('error', 'تسجيل الدخول غير مفعّل بعد.');
})->name('login.attempt');
Route::prefix('إنجاز')->group(function () {
Route
});
