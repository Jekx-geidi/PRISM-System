<?php

namespace App\Actions\Booking;

use App\Models\Appointment;
use App\Support\Audit;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Appointment transitions (UF.md). Each locks the row, checks state and version (409 when stale),
 * bumps the version and records an audit event. Staff transitions arrive with B3.
 */
final class AppointmentWorkflow
{
    /**
     * Resident cancels their own confirmed appointment before it starts.
     */
    public function cancelByResident(Appointment $appointment, int $version, ?string $reason): void
    {
        DB::transaction(function () use ($appointment, $version, $reason) {
            $locked = Appointment::query()->whereKey($appointment->id)->lockForUpdate()->firstOrFail();

            if ($locked->status !== Appointment::CONFIRMED || $locked->version !== $version) {
                abort(409, __('This appointment has changed since you opened it. Refresh and try again.'));
            }
            if ($locked->starts_at->lessThanOrEqualTo(CarbonImmutable::now())) {
                throw ValidationException::withMessages(['reason' => __('Appointments can only be cancelled before they start.')]);
            }

            $locked->status = Appointment::CANCELLED;
            $locked->cancel_reason = $reason;
            $locked->version = $locked->version + 1;
            $locked->save();

            Audit::record('appointment.cancelled', 'appointment', $locked->id, from: Appointment::CONFIRMED, to: Appointment::CANCELLED, reasonCode: 'by_resident');
        });

        BookAppointment::notify($appointment->fresh() ?? $appointment, null, 'appointment.cancelled');
    }
}
