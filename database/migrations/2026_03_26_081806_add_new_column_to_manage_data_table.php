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
        Schema::table('manage_data', function (Blueprint $table) {
            $table->string('phone_number')->nullable();
            $table->integer('number_of_children')->nullable();
            $table->date('dob')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('manage_data', function (Blueprint $table) {
            $table->dropColumn('phone_number');
            $table->dropColumn('number_of_children');
            $table->dropColumn('dob');
        });
    }
};
