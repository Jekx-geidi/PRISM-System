<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Admin\UserAdministration;
use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\Toast;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Account administration only: no resident registry content is exposed here.
 */
class UserController extends Controller
{
    public function __construct(private readonly UserAdministration $admin) {}

    public function index(Request $request): Response
    {
        Gate::authorize('viewAny', User::class);

        $search = trim((string) $request->query('q', ''));

        $users = User::query()
            ->with('roles:id,name')
            ->when($search !== '', function ($query) use ($search) {
                $like = '%'.str_replace(['%', '_'], ['\%', '\_'], $search).'%';
                $query->where(fn ($q) => $q->whereLike('name', $like)->orWhereLike('email', $like));
            })
            ->orderBy('name')
            ->paginate(25)
            ->withQueryString()
            ->through(fn (User $u) => [
                'id' => $u->id,
                'name' => $u->name,
                'email' => $u->email,
                'roles' => array_map(fn (Role $r) => $r->value, $u->roleNames()),
                'disabled' => $u->isDisabled(),
                'two_factor_enabled' => $u->two_factor_confirmed_at !== null,
                'email_verified' => $u->email_verified_at !== null,
                'is_self' => $u->id === $request->user()->id,
            ]);

        return Inertia::render('admin/users/index', [
            'users' => $users,
            'filters' => ['q' => $search],
            'staffRoles' => $this->staffRoleValues(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', User::class);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique(User::class, 'email')],
            'roles' => ['required', 'array', 'min:1'],
            'roles.*' => ['string', Rule::in($this->staffRoleValues())],
            'approval_documented' => ['sometimes', 'boolean'],
        ]);

        $this->admin->invite(
            $data['name'],
            $data['email'],
            $this->toRoles($data['roles']),
            (bool) ($data['approval_documented'] ?? false),
        );

        Toast::success(__('Invitation sent.'));

        return to_route('admin.users.index');
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        Gate::authorize('update', $user);

        $data = $request->validate([
            'roles' => ['sometimes', 'array'],
            'roles.*' => ['string', Rule::in($this->staffRoleValues())],
            'approval_documented' => ['sometimes', 'boolean'],
            'disabled' => ['sometimes', 'boolean'],
            'roles_submitted' => ['sometimes', 'boolean'],
        ]);

        // HTML forms omit unticked checkboxes entirely; the marker means "roles form submitted".
        if ($request->boolean('roles_submitted')) {
            $data['roles'] ??= [];
        }

        if (array_key_exists('roles', $data)) {
            $this->admin->changeStaffRoles($user, $this->toRoles($data['roles']), (bool) ($data['approval_documented'] ?? false));
        }

        if (array_key_exists('disabled', $data)) {
            $this->admin->setDisabled($user, (bool) $data['disabled']);
        }

        Toast::success(__('Account updated.'));

        return to_route('admin.users.index');
    }

    /**
     * @return list<string>
     */
    private function staffRoleValues(): array
    {
        return array_values(array_map(
            fn (Role $r) => $r->value,
            array_filter(Role::cases(), fn (Role $r) => $r->isStaff()),
        ));
    }

    /**
     * @param  array<int, string>  $values
     * @return list<Role>
     */
    private function toRoles(array $values): array
    {
        return array_values(array_map(fn (string $v) => Role::from($v), array_unique($values)));
    }
}
