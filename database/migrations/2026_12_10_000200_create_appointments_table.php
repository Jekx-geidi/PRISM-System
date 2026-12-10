<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Booking B2 (PRD R15, Database.md): appointments. The exclusion constraint makes overlapping
 * active appointments for one staff member impossible, across services and under concurrency.
 */
return new class extends Migration
{
    public function up(): void
    {
        // Needed for uuid equality inside a GiST exclusion constraint. Trusted extension (PG13+).
        DB::statement('CREATE EXTENSION IF NOT EXISTS btree_gist');

        Schema::create('appointments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('reference', 20)->unique();
            $table->foreignUuid('resident_id')->constrained()->restrictOnDelete();
            $table->foreignUuid('service_id')->constrained()->restrictOnDelete();
            $table->foreignUuid('assigned_staff_id')->constrained('users')->restrictOnDelete();
            $table->foreignUuid('booked_by')->constrained('users')->restrictOnDelete();
            $table->timestampTz('starts_at');
            $table->timestampTz('ends_at');
            $table->string('purpose', 500);
            $table->string('status', 20)->default('confirmed');
            $table->boolean('walk_in')->default(false);
            $table->string('cancel_reason', 500)->nullable();
            $table->unsignedInteger('version')->default(1);
            $table->timestampsTz();

            $table->index(['assigned_staff_id', 'starts_at']);
            $table->index(['resident_id', 'starts_at']);
            $table->index(['service_id', 'starts_at']);
            $table->index(['status', 'starts_at']);
        });

        DB::statement("ALTER TABLE appointments ADD CONSTRAINT appointments_status_check CHECK (status IN ('pending','confirmed','checked_in','in_service','completed','cancelled','no_show'))");
        DB::statement('ALTER TABLE appointments ADD CONSTRAINT appointments_range_check CHECK (starts_at < ends_at)');
        DB::statement('ALTER TABLE appointments ADD CONSTRAINT appointments_version_check CHECK (version >= 1)');
        DB::statement(<<<'SQL'
            ALTER TABLE appointments ADD CONSTRAINT appointments_no_staff_overlap
            EXCLUDE USING gist (assigned_staff_id WITH =, tstzrange(starts_at, ends_at, '[)') WITH &&)
            WHERE (status IN ('pending','confirmed','checked_in','in_service'))
        SQL);
    }

    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
