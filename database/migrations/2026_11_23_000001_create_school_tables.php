<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)->default('Editor');
            $table->boolean('active')->default(true);
            $table->unsignedSmallInteger('failed_attempts')->default(0);
            $table->timestamp('locked_until')->nullable();
        });
        Schema::create('school_settings', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->text('value')->nullable();
        });
        Schema::create('contents', function (Blueprint $table) {
            $table->id();
            $table->string('module', 40)->index();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('summary')->nullable();
            $table->longText('body')->nullable();
            $table->string('category')->nullable();
            $table->string('extra')->nullable();
            $table->string('image_path')->nullable();
            $table->string('image_alt')->nullable();
            $table->string('attachment_path')->nullable();
            $table->string('status', 20)->default('draft')->index();
            $table->timestamp('publish_at')->nullable();
            $table->date('starts_at')->nullable();
            $table->date('ends_at')->nullable();
            $table->boolean('featured')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
        Schema::create('school_classes', function (Blueprint $table) {
            $table->id();
            $table->string('name', 30)->unique();
            $table->unsignedTinyInteger('grade');
            $table->string('school_year', 20)->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('name', 160);
            $table->string('gender', 1);
            $table->string('student_number', 40)->nullable()->unique();
            $table->foreignId('school_class_id')->constrained('school_classes');
            $table->boolean('active')->default(true);
            $table->timestamps();
        });
        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_class_id')->constrained('school_classes');
            $table->unsignedTinyInteger('day');
            $table->time('starts_at');
            $table->time('ends_at');
            $table->string('subject', 120);
            $table->string('teacher_name', 160)->nullable();
            $table->timestamps();
            $table->index(['school_class_id', 'day', 'starts_at']);
        });
        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('contact', 160);
            $table->string('subject', 200);
            $table->text('message');
            $table->string('status', 20)->default('unread');
            $table->timestamps();
        });
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action', 80);
            $table->string('description');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['activity_logs', 'contact_messages', 'schedules', 'students', 'school_classes', 'contents', 'school_settings'] as $name) Schema::dropIfExists($name);
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'active', 'failed_attempts', 'locked_until']);
        });
    }
};
