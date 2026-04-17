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
    Schema::create('schools', function (Blueprint $table) {
        $table->id();
        $table->string('name', 255);
        $table->string('slug', 255)->unique();
        $table->string('school_logo', 255)->nullable();
        $table->text('about')->nullable();
        $table->string('principal_name', 255)->nullable();
        $table->string('principal_designation', 255)->nullable();
        $table->string('principal_pic', 255)->nullable();
        $table->text('principal_desk')->nullable();
        $table->string('school_type', 255)->nullable();
        $table->unsignedBigInteger('school_medium_id')->nullable();
        $table->string('registration_no', 255)->nullable();
        $table->string('status', 255)->default('active');
        $table->string('board', 255)->nullable();
        $table->unsignedBigInteger('user_id')->nullable();
        $table->integer('view_count')->default(0);
        $table->boolean('is_claimed')->default(false);
        $table->boolean('is_verify')->default(false);
        $table->boolean('is_mou')->default(false);
        $table->boolean('is_admission')->default(false);
        $table->boolean('is_trending')->default(false);
        $table->boolean('is_complete')->default(false);
        $table->string('category', 255)->nullable();
        $table->string('affiliated', 255)->nullable();
        $table->string('exam', 255)->nullable();
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('schools');
    }
};
