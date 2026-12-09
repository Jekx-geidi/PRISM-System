<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Where the resident lives inside the barangay, captured at self-registration so staff can verify
 * residency (requested by the project owner 2026-12-09; extends Database.md residents).
 * Nullable because registry-only records may be linked to a household instead.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('residents', function (Blueprint $table) {
            $table->string('sitio', 100)->nullable()->after('birth_date');
            $table->string('block', 30)->nullable()->after('sitio');
            $table->string('address_detail', 255)->nullable()->after('block');

            $table->index('sitio');
        });
    }

    public function down(): void
    {
        Schema::table('residents', function (Blueprint $table) {
            $table->dropIndex(['sitio']);
            $table->dropColumn(['sitio', 'block', 'address_detail']);
        });
    }
};
