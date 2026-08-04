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
        Schema::create('manage_data', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('job_number')->nullable();
            $table->string('financial_number')->nullable();
            $table->string('id_number')->nullable();
            $table->string('the_administration_he_works_in')->nullable();
            $table->string('marital_status')->nullable();
            $table->string('academic_qualification')->nullable();
            $table->string('job_grade')->nullable();
            $table->string('gender')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('manage_data');
    }
};
