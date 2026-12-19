<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * جدول الإعلانات (ينشرها الدكتور لفرقه أو مشرف النظام للجميع / لفريق معيّن).
     * team_id = null يعني:
     *   - إذا كان الكاتب دكتوراً: إعلان موجّه لكل فرقه.
     *   - إذا كان الكاتب مشرف النظام: إعلان عام لجميع المستخدمين.
     */
    public function up(): void
    {
        Schema::create('announcements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete(); // الكاتب
            $table->foreignId('team_id')->nullable()->constrained('teams')->cascadeOnDelete();
            $table->string('title');
            $table->text('body');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('announcements');
    }
};
