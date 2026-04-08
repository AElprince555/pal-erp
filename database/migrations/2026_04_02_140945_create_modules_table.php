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
                ->index()
                ->constrained('modules')
                ->cascadeOnUpdate()    // لو غيرت ID الأب، الأبناء يتحدثوا آلياً
                ->restrictOnDelete();  // يمنع حذف الأب لو لسه عنده أبناء (أمان عالي)

            // الكود التعريفي (مثل: FIN_GL)
            $table->string('code')->unique();
            $table->index('code');

            // الاسم والوصف (JSON لدعم اللغات)
            $table->json('name');
            $table->json('description')->nullable();

            // التحكم الديناميكي في العرض (رؤيتك للـ Levels)
            $table->unsignedTinyInteger('level')->default(1);
            $table->enum('type', ['folder', 'app', 'mix'])->default('folder');
            // واجهة المستخدم (UI)
            $table->string('icon')->default('o-folder');
            $table->string('route')->nullable();
            $table->integer('sort_order')->default(0);

            // الحالة وإعدادات الربط
            $table->boolean('is_active')->default(true);
            $table->json('settings')->nullable(); // هنا هنحط الـ Badges والـ Mapping
            $table->string('permission_key')->nullable();
            $table->json('metadata')->nullable();
            $table->index(['parent_id', 'sort_order', 'is_active']);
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
