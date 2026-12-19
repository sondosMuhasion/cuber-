<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * جدول المهام (ينشئها الدكتور  أو مشرف النظام لفريق معيّن).
     */
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('team_id')->constrained('teams')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete(); // منشئ المهمة
            $table->string('title');                                // عنوان المهمة
            $table->text('description')->nullable();                // وصف المهمة / التعليمات
            $table->dateTime('due_date');                           // موعد التسليم النهائي
            $table->unsignedSmallInteger('max_score')->default(100); // الدرجة العظمى
            $table->string('attachment_path')->nullable();          // ملف مرفق من الدكتور (اختياري)
            $table->string('attachment_name')->nullable();          // الاسم الأصلي للملف المرفق
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
