<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * إنشاء جدول المستخدمين (الطلاب، الدكاترة، مشرف النظام)
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');                                   // الاسم الكامل
            $table->string('email')->unique();            // البريد الإلكتروني
            $table->string('identifier', 50)->unique();               // الرقم الجامعي / الرقم الوظيفي / اسم المستخدم
            $table->enum('role', ['student', 'doctor', 'admin'])->default('student')->index();  // student | doctor | admin
            $table->string('password');
            $table->foreignId('team_id')
                ->nullable()
                ->after('role')
                ->constrained('teams')
                ->nullOnDelete();

            // بيانات أكاديمية / وظيفية (لا يستطيع الطالب تعديلها)
            $table->string('department')->nullable();                 // القسم / التخصص

            // بيانات شخصية يستطيع صاحب الحساب تعديلها من ملفه الشخصي
            $table->string('phone', 30)->nullable();                  // رقم التواصل
            $table->string('avatar')->nullable();                     // مسار الصورة الشخصية
            $table->string('housing_location')->nullable();           // مكان السكن الحالي
            $table->string('marital_status', 20)->nullable();         // الحالة الاجتماعية
            $table->string('facebook')->nullable();                   // حساب فيسبوك
            $table->string('instagram')->nullable();                  // حساب إنستغرام
            $table->string('linkedin')->nullable();                   // حساب لينكدإن
            $table->string('github')->nullable();                     // حساب جيت هب
            $table->string('twitter')->nullable();                    // حساب X (تويتر)

            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('users');
    }
};
