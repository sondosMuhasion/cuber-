<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * جدول الفرق (فرق مشاريع التخرج).
     */
    public function up(): void
    {
        Schema::create('teams', function (Blueprint $table) {
            $table->id();
            $table->string('name');                       // اسم الفريق
            $table->string('project_title');              // عنوان المشروع
            $table->text('description')->nullable();      // وصف المشروع / الفكرة
            $table->foreignId('supervisor_id')            // الدكتور المشرف
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->foreignId('leader_id')                // قائد الفريق (من الطلاب)
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('teams');
    }
};
