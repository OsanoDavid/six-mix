<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone_number', 30)->nullable();
            $table->string('gender', 60)->nullable();
            $table->string('birth_year_range', 30)->nullable();
            $table->string('study_level', 80)->nullable();
            $table->string('occupation')->nullable();
            $table->string('course')->nullable();
            $table->string('location')->nullable();
            $table->text('skills')->nullable();
            $table->text('bio')->nullable();
            $table->string('profile_photo_path')->nullable();
            $table->timestamp('profile_setup_expires_at')->nullable();
            $table->timestamp('profile_completed_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'phone_number', 'gender', 'birth_year_range', 'study_level',
                'occupation', 'course', 'location', 'skills', 'bio',
                'profile_photo_path', 'profile_setup_expires_at', 'profile_completed_at',
            ]);
        });
    }
};
