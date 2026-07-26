<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1️⃣ USERS TABLE
        Schema::table('users', function (Blueprint $table) {
            // Add any missing columns
            if (!Schema::hasColumn('users', 'service')) {
                $table->string('service')->nullable();
            }

            if (!Schema::hasColumn('users', 'head_admin')) {
                $table->tinyInteger('head_admin')->default(0);
            }

            if (!Schema::hasColumn('users', 'email_verified_at')) {
                $table->timestamp('email_verified_at')->nullable();
            }
        });


        // 2️⃣ EVENTS TABLE
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('location');
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->text('description')->nullable();
            $table->enum('status', ['active', 'finished', 'archived'])->default('active');
            $table->string('service')->nullable();
            $table->string('checkin_token', 36)->nullable()->index();
            $table->timestamps();
        });

        // 3️⃣ ANNOUNCEMENTS TABLE
        Schema::create('announcements', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('content');
            $table->tinyInteger('active')->default(1);
            $table->timestamps();
        });

        // 4️⃣ EVENT_VOLUNTEER TABLE (depends on users & events)
        Schema::create('event_volunteer', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained('events')->cascadeOnDelete();
            $table->foreignId('volunteer_id')->constrained('users')->cascadeOnDelete();
            $table->string('status', 50)->nullable()->default('pending');
            $table->tinyInteger('attended')->nullable()->default(0);
            $table->string('checkin_token', 255)->nullable();
            $table->dateTime('check_in_time')->nullable();
            $table->timestamps();
        });

        // 5️⃣ BASE LARAVEL TABLES
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });
    }

    public function down(): void
    {
        // Drop dependent tables first
        Schema::dropIfExists('event_volunteer');
        Schema::dropIfExists('announcements');
        Schema::dropIfExists('events');
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'service')) {
                $table->dropColumn('service');
            }
            if (Schema::hasColumn('users', 'head_admin')) {
                $table->dropColumn('head_admin');
            }
            if (Schema::hasColumn('users', 'email_verified_at')) {
                $table->dropColumn('email_verified_at');
            }
        });

        Schema::dropIfExists('password_reset_tokens');
    }
};
