<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('submission_children', function (Blueprint $table) {
            $table->id();

            $table->foreignId('submission_id')
                ->constrained('submissions')
                ->cascadeOnDelete();

            $table->string('name');                              // الاسم
            $table->enum('gender', ['male', 'female']);          // الجنس
            $table->date('birth_date')->nullable();              // تاريخ الميلاد
            $table->string('id_number', 20)->nullable();         // الهوية

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('submission_children');
    }
};
