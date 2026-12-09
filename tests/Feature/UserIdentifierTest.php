<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Tests\TestCase;

/**
 * Database.md: UUID primary keys. Sequential IDs would let one account guess another's.
 */
class UserIdentifierTest extends TestCase
{
    use RefreshDatabase;

    public function test_users_are_identified_by_uuid(): void
    {
        $user = User::factory()->create();

        $this->assertTrue(Str::isUuid($user->id), "Expected UUID, got [{$user->id}]");
    }

    public function test_users_primary_key_column_is_uuid(): void
    {
        $this->assertSame('uuid', Schema::getColumnType('users', 'id'));
    }

    public function test_sessions_reference_users_by_uuid(): void
    {
        $this->assertSame('uuid', Schema::getColumnType('sessions', 'user_id'));
    }
}
