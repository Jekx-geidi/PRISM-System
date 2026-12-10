<?php

namespace App\Http\Controllers;

use App\Enums\Role;
use App\Models\Appointment;
use App\Models\CertificateRequest;
use App\Models\Service;
use App\Models\User;
use App\Support\StaffQueues;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

/**
 * UIS /home dashboard. Resident: verification status and own latest requests. Staff: queue counts
 * for their roles. Admin: account counts. Never another resident's records.
 */
class HomeController extends Controller
{
    public function show(Request $request): View
    {
        $user = $request->user();
        $resident = $user->hasRole(Role::Resident)
            ? $user->resident()->first(['id', 'reference', 'residency_status'])
            : null;

        $recent = $resident === null ? [] : CertificateRequest::query()
            ->where('resident_id', $resident->id)
            ->with('type:id,name')
            ->latest()
            ->limit(3)
            ->get()
            ->map(fn (CertificateRequest $r) => [
                'id' => $r->id,
                'reference' => $r->reference,
                'type' => $r->type->name,
                'status' => $r->status,
                'created_at' => $r->created_at,
            ])
            ->all();

        $upcoming = $resident === null ? [] : Appointment::query()
            ->where('resident_id', $resident->id)
            ->active()
            ->where('ends_at', '>', now())
            ->with('service:id,name')
            ->orderBy('starts_at')
            ->limit(3)
            ->get()
            ->map(fn (Appointment $a) => [
                'id' => $a->id,
                'reference' => $a->reference,
                'service' => $a->service->name,
                'status' => $a->status,
                'starts_at' => $a->starts_at,
            ])
            ->all();

        $staff = $user->isStaff();

        return view($staff ? 'home.staff' : 'home.resident', [
            'resident' => $resident?->only(['reference', 'residency_status']),
            'recentRequests' => $recent,
            'upcomingAppointments' => $upcoming,
            'bookableCodes' => $staff ? [] : Service::query()->bookable()->pluck('code')->all(),
            'queues' => StaffQueues::for($user),
            'accounts' => $user->hasRole(Role::Admin) ? self::accountCounts() : null,
            'isCouncilor' => $user->hasRole(Role::Councilor),
            'greeting' => self::greeting(),
            'firstName' => explode(' ', $user->name)[0],
            'roleLabel' => self::roleLabel($user),
        ]);
    }

    private static function greeting(): string
    {
        $hour = Carbon::now((string) config('prism.display_timezone'))->hour;

        return match (true) {
            $hour < 12 => 'Good morning',
            $hour < 18 => 'Good afternoon',
            default => 'Good evening',
        };
    }

    private static function roleLabel(User $user): string
    {
        $labels = [
            'captain' => 'Barangay Captain',
            'secretary' => 'Barangay Secretary',
            'councilor' => 'Councilor',
            'admin' => 'System Administrator',
            'resident' => 'Resident',
        ];
        $roles = array_map(fn (Role $role) => $role->value, $user->roleNames());

        foreach ($labels as $role => $label) {
            if (in_array($role, $roles, true)) {
                return $label;
            }
        }

        return 'Resident';
    }

    /**
     * @return array{staff: int, disabled: int}
     */
    private static function accountCounts(): array
    {
        $staffRoles = array_map(fn (Role $r) => $r->value, array_filter(Role::cases(), fn (Role $r) => $r->isStaff()));

        return [
            'staff' => User::query()->whereNull('disabled_at')
                ->whereHas('roles', fn ($q) => $q->whereIn('name', $staffRoles))->count(),
            'disabled' => User::query()->whereNotNull('disabled_at')->count(),
        ];
    }
}
