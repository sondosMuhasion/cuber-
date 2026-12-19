<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * ملفات الفريق المشتركة (يرفعها الطلاب أو الدكتور المشرف).
     */
    public function up(): void
    {
        Schema::create('team_files', function (Blueprint $table) {
            $table->id();
            $table->foreignId('team_id')->constrained('teams')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete(); // الرافع
            $table->string('original_name');
            $table->string('path');
            $table->unsignedBigInteger('size')->default(0); // الحجم بالبايت
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('team_files');
    }
};
