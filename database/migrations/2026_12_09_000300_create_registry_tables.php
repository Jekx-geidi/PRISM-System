<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('households', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('reference', 20)->unique();
            $table->string('purok', 100);
            $table->string('address', 255);
            $table->timestampsTz();
        });

        Schema::create('residents', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->nullable()->unique()->constrained()->restrictOnDelete();
            $table->foreignUuid('household_id')->nullable()->constrained()->restrictOnDelete();
            $table->string('reference', 20)->unique();
            $table->string('given_name', 100);
            $table->string('family_name', 100);
            $table->date('birth_date')->nullable();
            $table->string('residency_status', 20)->default('pending');
            $table->foreignUuid('verified_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->timestampTz('verified_at')->nullable();
            $table->timestampsTz();

            $table->index('household_id');
            $table->index(['residency_status', 'created_at']);
            $table->index(['family_name', 'given_name']);
        });

        DB::statement("ALTER TABLE residents ADD CONSTRAINT residents_status_check CHECK (residency_status IN ('pending','verified','rejected'))");
        DB::statement("ALTER TABLE residents ADD CONSTRAINT residents_verified_check CHECK (residency_status <> 'verified' OR (verified_by IS NOT NULL AND verified_at IS NOT NULL))");
    }

    public function down(): void
    {
        Schema::dropIfExists('residents');
        Schema::dropIfExists('households');
    }
};
