<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * الصفحة الرئيسية "/" : تحويل المستخدم حسب حالته.
 * - زائر غير مسجل: صفحة تسجيل الدخول.
 * - مستخدم مسجل: لوحة التحكم الخاصة بدوره.
 */
class HomeController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        return $request->user()
            ? redirect($request->user()->dashboardUrl())
            : redirect()->route('login');
    }
}
