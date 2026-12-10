<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Booking B1 (PRD R13/R14, Database.md): service catalog, staff-service assignments,
 * weekly staff availability, unavailability ranges and office closures.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('code', 10)->unique();
            $table->string('name', 150)->unique();
            $table->text('description');
            $table->text('requirements_text');
            // Display only: payments are deferred (PRD).
            $table->string('fee_text', 100)->nullable();
            $table->unsignedSmallInteger('duration_minutes');
            $table->boolean('active')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestampsTz();
        });

        DB::statement('ALTER TABLE services ADD CONSTRAINT services_duration_check CHECK (duration_minutes IN (15, 30, 60))');

        Schema::create('staff_service_assignments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('staff_id')->constrained('users')->restrictOnDelete();
            $table->foreignUuid('service_id')->constrained()->restrictOnDelete();
            $table->foreignUuid('assigned_by')->constrained('users')->restrictOnDelete();
            $table->boolean('active')->default(true);
            $table->timestampsTz();

            $table->unique(['staff_id', 'service_id']);
            $table->index(['service_id', 'active']);
        });

        Schema::create('staff_availability', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('staff_id')->constrained('users')->restrictOnDelete();
            // ISO day of week, 1 = Monday … 7 = Sunday, in Asia/Manila.
            $table->unsignedSmallInteger('day_of_week');
            $table->time('start_time');
            $table->time('end_time');
            $table->timestampsTz();

            $table->index(['staff_id', 'day_of_week']);
        });

        DB::statement('ALTER TABLE staff_availability ADD CONSTRAINT staff_availability_day_check CHECK (day_of_week BETWEEN 1 AND 7)');
        DB::statement('ALTER TABLE staff_availability ADD CONSTRAINT staff_availability_range_check CHECK (start_time < end_time)');

        Schema::create('staff_unavailability', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('staff_id')->constrained('users')->restrictOnDelete();
            $table->timestampTz('starts_at');
            $table->timestampTz('ends_at');
            $table->string('reason', 200);
            $table->foreignUuid('created_by')->constrained('users')->restrictOnDelete();
            $table->timestampsTz();

            $table->index(['staff_id', 'starts_at']);
        });

        DB::statement('ALTER TABLE staff_unavailability ADD CONSTRAINT staff_unavailability_range_check CHECK (starts_at < ends_at)');

        Schema::create('office_closures', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->date('date')->unique();
            $table->string('reason', 200);
            $table->timestampsTz();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('office_closures');
        Schema::dropIfExists('staff_unavailability');
        Schema::dropIfExists('staff_availability');
        Schema::dropIfExists('staff_service_assignments');
        Schema::dropIfExists('services');
    }
};
