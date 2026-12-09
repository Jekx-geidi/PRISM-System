<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(DB::raw('gen_random_uuid()'));
            $table->string('name')->unique();
            $table->timestampsTz();
        });

        DB::statement("ALTER TABLE roles ADD CONSTRAINT roles_name_check CHECK (name IN ('admin','captain','secretary','councilor','resident'))");

        // Roles are part of the schema contract, not seed data.
        foreach (['admin', 'captain', 'secretary', 'councilor', 'resident'] as $name) {
            DB::table('roles')->insert(['name' => $name, 'created_at' => now(), 'updated_at' => now()]);
        }

        Schema::create('user_roles', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(DB::raw('gen_random_uuid()'));
            $table->foreignUuid('user_id')->constrained()->restrictOnDelete();
            $table->foreignUuid('role_id')->constrained()->restrictOnDelete();
            $table->timestampsTz();
            $table->unique(['user_id', 'role_id']);
            $table->index('role_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_roles');
        Schema::dropIfExists('roles');
    }
};
