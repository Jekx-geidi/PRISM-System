<?php

namespace App\Http\Controllers;

use App\Actions\Booking\AppointmentWorkflow;
use App\Actions\Booking\Availability;
use App\Actions\Booking\BookAppointment;
use App\Http\Requests\Booking\CancelAppointmentRequest;
use App\Http\Requests\Booking\StoreAppointmentRequest;
use App\Models\Appointment;
use App\Models\AuditEvent;
use App\Models\Service;
use App\Support\Idempotency;
use App\Support\Toast;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

/**
 * UIS /bookings: the signed-in resident's own appointments (PRD R15). Resident identity always
 * comes from the session; staff identity is never shown before assignment and never chosen here.
 */
class BookingController extends Controller
{
    public function index(Request $request): Response
    {
        $resident = $request->user()->resident;
        $now = CarbonImmutable::now();

        $rows = Appointment::query()
            ->where('resident_id', $resident?->id)
            ->with('service:id,name')
            ->orderByDesc('starts_at')
            ->limit(100)
            ->get()
            ->map(fn (Appointment $a) => [
                'id' => $a->id,
                'reference' => $a->reference,
                'service' => $a->service->name,
                'status' => $a->status,
                'starts_at' => $a->starts_at->toIso8601String(),
                'upcoming' => $a->isActive() && $a->ends_at->greaterThan($now),
            ]);

        return Inertia::render('bookings/index', [
            'upcoming' => $rows->where('upcoming', true)->sortBy('starts_at')->values(),
            'past' => $rows->where('upcoming', false)->values(),
            'canBook' => Gate::allows('create', Appointment::class),
        ]);
    }

    public function create(Request $request, Availability $availability): Response
    {
        Gate::authorize('create', Appointment::class);

        $services = Service::query()
            ->bookable()
            ->orderBy('sort_order')
            ->orderBy('code')
            ->get(['id', 'code', 'name', 'description', 'requirements_text', 'fee_text', 'duration_minutes']);

        $selected = $request->query('service');
        $selectedId = $services->first(fn (Service $s) => $s->id === $selected || $s->code === $selected)?->id;
        $today = CarbonImmutable::now((string) config('prism.display_timezone'));

        return Inertia::render('bookings/create', [
            'services' => $services,
            'selectedService' => $selectedId,
            'minDate' => $today->toDateString(),
            'maxDate' => $today->addDays($availability->horizonDays())->toDateString(),
        ]);
    }

    public function store(StoreAppointmentRequest $request, BookAppointment $booking): RedirectResponse
    {
        $user = $request->user();
        /** @var array{service_id: string, starts_at: string, purpose: string} $data */
        $data = $request->validated();
        $service = Service::query()->findOrFail($data['service_id']);

        $id = Idempotency::run($user, 'bookings.store', $request->header(Idempotency::HEADER), $data,
            fn () => $booking->book($user->resident, $service, $request->startsAt(), $data['purpose'], $user)->id);

        Toast::success(__('Appointment confirmed.'));

        return to_route('bookings.show', $id);
    }

    public function show(Appointment $appointment): Response
    {
        Gate::authorize('viewOwn', $appointment);

        $appointment->loadMissing('service:id,name,requirements_text,fee_text');

        return Inertia::render('bookings/show', [
            'appointment' => [
                'id' => $appointment->id,
                'reference' => $appointment->reference,
                'service' => $appointment->service->name,
                'requirements' => $appointment->service->requirements_text,
                'fee' => $appointment->service->fee_text,
                'purpose' => $appointment->purpose,
                'status' => $appointment->status,
                'starts_at' => $appointment->starts_at->toIso8601String(),
                'ends_at' => $appointment->ends_at->toIso8601String(),
                'version' => $appointment->version,
                'can_cancel' => $appointment->status === Appointment::CONFIRMED && $appointment->starts_at->isFuture(),
            ],
            'timeline' => AuditEvent::query()
                ->where('resource_type', 'appointment')
                ->where('resource_id', $appointment->id)
                ->whereNotNull('to_status')
                ->orderBy('created_at')
                ->get(['to_status', 'created_at'])
                ->map(fn (AuditEvent $e) => ['to_status' => $e->to_status, 'at' => $e->created_at->toIso8601String()])
                ->all(),
        ]);
    }

    public function cancel(CancelAppointmentRequest $request, Appointment $appointment, AppointmentWorkflow $workflow): RedirectResponse
    {
        /** @var array{version: int|string, reason?: string|null} $data */
        $data = $request->validated();

        $workflow->cancelByResident($appointment, (int) $data['version'], $data['reason'] ?? null);
        Toast::success(__('Appointment cancelled.'));

        return to_route('bookings.show', $appointment);
    }
}
