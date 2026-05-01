<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('users')) {
            Schema::create('users', function (Blueprint $table): void {
                $table->id();
                $table->string('name', 120);
                $table->string('email', 190)->unique();
                $table->string('password_hash');
                $table->enum('role', ['student', 'instructor', 'admin'])->default('student');
                $table->timestamp('created_at')->useCurrent();
            });
        }

        if (!Schema::hasTable('courses')) {
            Schema::create('courses', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('instructor_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('title', 180);
                $table->string('slug', 200)->unique();
                $table->text('description');
                $table->enum('level', ['beginner', 'intermediate', 'advanced'])->default('beginner');
                $table->unsignedInteger('price_cents')->default(0);
                $table->boolean('published')->default(false);
                $table->boolean('is_featured')->default(false);
                $table->timestamp('created_at')->useCurrent();
                $table->timestamp('updated_at')->nullable()->useCurrentOnUpdate();
            });
        }

        if (!Schema::hasTable('lessons')) {
            Schema::create('lessons', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('course_id')->constrained('courses')->cascadeOnDelete();
                $table->string('title', 180);
                $table->unsignedInteger('position');
                $table->mediumText('content');
                $table->string('video_url')->nullable();
                $table->unsignedInteger('duration_minutes')->default(0);
                $table->boolean('is_preview')->default(false);
                $table->timestamp('created_at')->useCurrent();
                $table->unique(['course_id', 'position']);
            });
        }

        if (!Schema::hasTable('enrollments')) {
            Schema::create('enrollments', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->foreignId('course_id')->constrained('courses')->cascadeOnDelete();
                $table->enum('status', ['active', 'completed', 'cancelled'])->default('active');
                $table->timestamp('enrolled_at')->useCurrent();
                $table->unique(['user_id', 'course_id']);
            });
        }

        if (!Schema::hasTable('lesson_progress')) {
            Schema::create('lesson_progress', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->foreignId('lesson_id')->constrained('lessons')->cascadeOnDelete();
                $table->boolean('is_completed')->default(false);
                $table->timestamp('completed_at')->nullable();
                $table->unique(['user_id', 'lesson_id']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('lesson_progress');
        Schema::dropIfExists('enrollments');
        Schema::dropIfExists('lessons');
        Schema::dropIfExists('courses');
        Schema::dropIfExists('users');
    }
};
