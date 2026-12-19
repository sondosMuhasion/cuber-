<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * جدول تسليمات الطلاب للمهام (ملف واحد لكل طالب في كل مهمة، قابل للاستبدال قبل التصحيح).
     */
    public function up(): void
    {
        Schema::create('submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('task_id')->constrained('tasks')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete(); // الطالب صاحب التسليم
            $table->string('file_path');                    // مسار الملف المخزن
            $table->string('original_name');                // الاسم الأصلي للملف
            $table->text('notes')->nullable();              // ملاحظات الطالب عند التسليم
            $table->unsignedSmallInteger('grade')->nullable(); // الدرجة بعد التصحيح
            $table->text('feedback')->nullable();           // ملاحظات الدكتور على التسليم
            $table->foreignId('graded_by')->nullable()->constrained('users')->nullOnDelete(); // من قام بالتصحيح
            $table->timestamp('graded_at')->nullable();     // وقت التصحيح
            $table->timestamps();

            $table->unique(['task_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('submissions');
    }
};
