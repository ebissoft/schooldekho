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
        Schema::create('school_academics', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->onDelete('cascade');
            $table->string('academic_year', 9); // e.g., 2023-2024
            $table->integer('student_appear')->default(0);
            $table->integer('student_passed')->default(0);
            $table->integer('abv_nine_five')->default(0);
            $table->integer('abv_ninty')->default(0);
            $table->integer('abv_eighty')->default(0);
            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('school_academics');
    }
};
