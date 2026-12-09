<?php

namespace Tests\Feature\Identity;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class RolesTest extends TestCase
{
    use RefreshDatabase;

    public function test_contract_roles_exist_after_migration(): void
    {
        $this->assertEqualsCanonicalizing(
            ['admin', 'captain', 'secretary', 'councilor', 'resident'],
            DB::table('roles')->pluck('name')->all(),
        );
    }

    public function test_user_can_be_granted_roles(): void
    {
        $user = User::factory()->create();

        $user->grantRole(Role::Secretary);

        $this->assertTrue($user->fresh()->hasRole(Role::Secretary));
        $this->assertFalse($user->fresh()->hasRole(Role::Captain));
    }

    public function test_granting_the_same_role_twice_is_harmless(): void
    {
        $user = User::factory()->create();

        $user->grantRole(Role::Captain);
        $user->grantRole(Role::Captain);

        $this->assertSame(1, DB::table('user_roles')->where('user_id', $user->id)->count());
    }

    public function test_database_rejects_duplicate_role_pairs(): void
    {
        $user = User::factory()->create();
        $roleId = DB::table('roles')->where('name', 'resident')->value('id');
        DB::table('user_roles')->insert(['user_id' => $user->id, 'role_id' => $roleId]);

        $this->expectException(QueryException::class);
        DB::table('user_roles')->insert(['user_id' => $user->id, 'role_id' => $roleId]);
    }

    public function test_staff_roles_are_identified(): void
    {
        $this->assertTrue(Role::Captain->isStaff());
        $this->assertTrue(Role::Admin->isStaff());
        $this->assertFalse(Role::Resident->isStaff());
    }
}
