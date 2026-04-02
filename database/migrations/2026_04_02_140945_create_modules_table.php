<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('modules', function (Blueprint $table) {
            $table->id();
            // الربط الشجري مع قيود الحماية اللي طلبتها
            $table->foreignId('parent_id')
                ->nullable()
                ->constrained('modules')
                ->cascadeOnUpdate()    // لو غيرت ID الأب، الأبناء يتحدثوا آلياً
                ->restrictOnDelete();  // يمنع حذف الأب لو لسه عنده أبناء (أمان عالي)

            // الكود التعريفي (مثل: FIN_GL)
            $table->string('code')->unique();

            // الاسم والوصف (JSON لدعم اللغات)
            $table->json('name');
            $table->json('description')->nullable();

            // التحكم الديناميكي في العرض (رؤيتك للـ Levels)
            $table->unsignedTinyInteger('level')->default(1);
            $table->enum('type', ['root', 'module', 'submodule', 'app', 'subapp'])->default('module');

            // واجهة المستخدم (UI)
            $table->string('icon')->nullable();
            $table->string('route')->nullable();
            $table->integer('sort_order')->default(0);

            // الحالة وإعدادات الربط
            $table->boolean('is_active')->default(true);
            $table->json('settings')->nullable(); // هنا هنحط الـ Badges والـ Mapping
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('modules');
    }
};
