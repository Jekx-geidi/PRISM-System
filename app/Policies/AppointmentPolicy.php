<?php

namespace App\Policies;

use App\Enums\Role;
use App\Models\Appointment;
use App\Models\User;
use Illuminate\Auth\Access\Response;

/**
 * PRD R15. Verified residents book and see their own appointments only; another resident's
 * appointment ID returns 404. Staff and admin access arrives with B3.
 */
class AppointmentPolicy
{
    public function create(User $user): Response
    {
        if (! $user->hasRole(Role::Resident)) {
            return Response::deny(__('Only residents can book appointments online.'));
        }

        return $user->resident?->isVerified()
            ? Response::allow()
            : Response::deny(__('Your residency must be verified by the barangay before you can book appointments.'));
    }

    public function viewOwn(User $user, Appointment $appointment): Response
    {
        return $this->owns($user, $appointment) ? Response::allow() : Response::denyAsNotFound();
    }

    public function cancelOwn(User $user, Appointment $appointment): Response
    {
        return $this->owns($user, $appointment) ? Response::allow() : Response::denyAsNotFound();
    }

    private function owns(User $user, Appointment $appointment): bool
    {
        return $user->hasRole(Role::Resident)
            && $user->resident !== null
            && $user->resident->id === $appointment->resident_id;
    }
}
