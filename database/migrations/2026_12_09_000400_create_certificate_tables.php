<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Certificates (Database.md, UF.md), plus idempotency keys and in-app notifications used by
 * certificate workflow from M2 onwards.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('certificate_types', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name', 150)->unique();
            $table->text('requirements_text');
            $table->boolean('active')->default(true);
            $table->unsignedSmallInteger('template_version')->default(1);
            $table->timestampsTz();
        });

        Schema::create('certificate_requests', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('reference', 20)->unique();
            $table->foreignUuid('resident_id')->constrained()->restrictOnDelete();
            $table->foreignUuid('certificate_type_id')->constrained()->restrictOnDelete();
            $table->string('purpose', 500);
            $table->string('status', 20)->default('submitted');
            $table->string('reason', 500)->nullable();
            $table->unsignedInteger('version')->default(1);
            $table->timestampsTz();

            $table->index(['resident_id', 'created_at']);
            $table->index(['status', 'created_at']);
            $table->index('certificate_type_id');
        });

        DB::statement("ALTER TABLE certificate_requests ADD CONSTRAINT certificate_requests_status_check CHECK (status IN ('submitted','needs_correction','under_review','approved','rejected','issued','revoked'))");
        DB::statement('ALTER TABLE certificate_requests ADD CONSTRAINT certificate_requests_version_check CHECK (version >= 1)');

        Schema::create('certificates', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('request_id')->unique()->constrained('certificate_requests')->restrictOnDelete();
            $table->string('serial', 30)->unique();
            $table->char('token_hash', 64)->unique();
            $table->string('storage_key', 255);
            $table->foreignUuid('issued_by')->constrained('users')->restrictOnDelete();
            $table->timestampTz('issued_at');
            $table->timestampTz('revoked_at')->nullable();
            $table->string('revoked_reason', 500)->nullable();
            $table->timestampsTz();

            $table->index('issued_by');
        });

        DB::statement('ALTER TABLE certificates ADD CONSTRAINT certificates_revocation_check CHECK ((revoked_at IS NULL) = (revoked_reason IS NULL))');

        Schema::create('idempotency_keys', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->constrained()->cascadeOnDelete();
            $table->string('route', 100);
            $table->string('key', 100);
            $table->char('request_hash', 64);
            $table->string('response_reference', 100)->nullable();
            $table->timestampTz('expires_at');
            $table->timestampTz('created_at');

            $table->unique(['user_id', 'route', 'key']);
            $table->index('expires_at');
        });

        Schema::create('notifications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->constrained()->cascadeOnDelete();
            $table->string('type', 100);
            $table->string('resource_type', 50);
            $table->uuid('resource_id');
            $table->timestampTz('read_at')->nullable();
            $table->timestampsTz();

            $table->index(['user_id', 'read_at']);
            $table->index(['user_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('idempotency_keys');
        Schema::dropIfExists('certificates');
        Schema::dropIfExists('certificate_requests');
        Schema::dropIfExists('certificate_types');
    }
};
