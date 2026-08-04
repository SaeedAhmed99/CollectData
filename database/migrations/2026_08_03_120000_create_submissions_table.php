<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('submissions', function (Blueprint $table) {
            $table->id();

            $table->string('name');                       // الاسم
            $table->string('id_number', 20)->unique();    // رقم الهوية
            $table->string('rank');                       // الرتبة
            $table->date('rank_date');                    // تاريخ الرتبة
            $table->date('taking_date');                  // تاريخ الأخذ
            $table->enum('marital_status', ['single', 'married']); // الحالة الاجتماعية
            $table->unsignedSmallInteger('children_count')->default(0); // عدد الأولاد
            $table->date('birth_date');                   // تاريخ الميلاد
            $table->string('birth_place');                // مكان الميلاد
            $table->string('qualification');              // المؤهل العلمي
            $table->text('address');                      // العنوان

            $table->timestamps();

            $table->index('name');
            $table->index('rank');
            $table->index('marital_status');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('submissions');
    }
};
