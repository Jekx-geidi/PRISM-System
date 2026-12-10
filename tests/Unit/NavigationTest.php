<?php

namespace Tests\Unit;

use App\Enums\Role;
use App\Models\User;
use App\Support\Navigation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * UIS bottom navigation per role (ported from navigation.test.ts).
 */
class NavigationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return list<string>
     */
    private function labels(Role $role): array
    {
        $user = User::factory()->withRole($role)->create();

        return array_column(Navigation::for($user), 'label');
    }

    public function test_residents_get_the_portal_navigation(): void
    {
        $this->assertSame(['Home', 'Bookings', 'Reports', 'AI Chat', 'Account'], $this->labels(Role::Resident));
    }

    public function test_resident_features_not_in_the_pilot_are_not_links(): void
    {
        $user = User::factory()->withRole(Role::Resident)->create();
        $unavailable = array_filter(Navigation::for($user), fn ($i) => isset($i['unavailable']));

        $this->assertSame(['Reports', 'AI Chat'], array_values(array_column($unavailable, 'label')));
        $this->assertSame([null, null], array_values(array_column($unavailable, 'href')));
    }

    public function test_resident_bookings_link_to_my_bookings(): void
    {
        $user = User::factory()->withRole(Role::Resident)->create();
        $bookings = array_values(array_filter(Navigation::for($user), fn ($i) => $i['label'] === 'Bookings'))[0];

        $this->assertSame('/bookings', $bookings['href']);
        $this->assertArrayNotHasKey('unavailable', $bookings);
    }

    public function test_secretary_and_captain_get_work_hub(): void
    {
        $this->assertSame(['Home', 'Work', 'More'], $this->labels(Role::Secretary));
        $this->assertSame(['Home', 'Work', 'More'], $this->labels(Role::Captain));
    }

    public function test_admin_gets_accounts_and_never_registry_work(): void
    {
        $user = User::factory()->withRole(Role::Admin)->create();
        $items = Navigation::for($user);

        $this->assertSame(['Home', 'Accounts', 'More'], array_column($items, 'label'));
        $this->assertEmpty(array_filter($items, fn ($i) => str_starts_with((string) $i['href'], '/staff')));
    }

    public function test_is_current_matches_prefix_and_children_but_not_lookalikes(): void
    {
        $item = ['label' => 'Home', 'href' => '/home', 'icon' => 'house', 'match' => ['/home']];

        $this->assertTrue(Navigation::isCurrent($item, '/home'));
        $this->assertTrue(Navigation::isCurrent($item, '/home/x'));
        $this->assertFalse(Navigation::isCurrent($item, '/homepage'));
    }
}
