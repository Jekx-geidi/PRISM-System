<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * The schema contract relies on PostgreSQL features (UUID, JSONB, check constraints,
 * triggers). Tests must never silently fall back to SQLite or touch the dev database.
 */
class DatabaseConnectionTest extends TestCase
{
    public function test_tests_run_against_postgresql(): void
    {
        $this->assertSame('pgsql', DB::connection()->getDriverName());
    }

    public function test_tests_use_the_dedicated_test_database(): void
    {
        $this->assertSame('prism_test', DB::connection()->getDatabaseName());
    }
}
