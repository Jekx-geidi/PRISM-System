<?php

namespace Tests\Feature\Booking;

use App\Enums\Role;
use App\Models\Appointment;
use App\Models\AuditEvent;
use App\Models\InAppNotification;
use App\Models\OfficeClosure;
use App\Models\Resident;
use App\Models\Service;
use App\Models\StaffAvailability;
use App\Models\StaffServiceAssignment;
use App\Models\StaffUnavailability;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Testing\TestResponse;
use Inertia\Testing\AssertableInertia;
use Tests\TestCase;

/**
 * PRD R15 / UAT TC-15: slots, routing to authorized free staff, overlap prevention, own bookings.
 * Clock: Monday 2026-12-14 07:00 Asia/Manila (= Sunday 23:00 UTC).
 */
class AppointmentBookingTest extends TestCase
{
    use RefreshDatabase;

    private const MONDAY = '2026-12-14';

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo(CarbonImmutable::parse(self::MONDAY.' 07:00', 'Asia/Manila'));
    }

    /** Local Manila time on the test Monday, as an ISO string the booking form submits. */
    private function at(string $time, string $date = self::MONDAY): string
    {
        return CarbonImmutable::parse("$date $time", 'Asia/Manila')->utc()->toIso8601String();
    }

    private function staff(string $name = 'Staff'): User
    {
        $staff = User::factory()->withRole(Role::Secretary)->create(['name' => $name]);
        foreach (range(1, 5) as $day) {
            foreach ([['08:00', '12:00'], ['13:00', '17:00']] as [$start, $end]) {
                StaffAvailability::query()->create(['staff_id' => $staff->id, 'day_of_week' => $day, 'start_time' => $start, 'end_time' => $end]);
            }
        }

        return $staff;
    }

    private function service(User ...$staff): Service
    {
        $service = Service::factory()->create(['duration_minutes' => 30]);
        foreach ($staff as $member) {
            StaffServiceAssignment::query()->create(['staff_id' => $member->id, 'service_id' => $service->id, 'assigned_by' => $member->id]);
        }

        return $service;
    }

    private function resident(string $status = Resident::VERIFIED): User
    {
        $user = User::factory()->withRole(Role::Resident)->create();
        $factory = Resident::factory();
        ($status === Resident::VERIFIED ? $factory->verified() : $factory)->create(['user_id' => $user->id]);

        return $user;
    }

    /**
     * @return list<string>
     */
    private function slotTimes(User $user, Service $service, string $date = self::MONDAY): array
    {
        return array_column($this->actingAs($user)->getJson(route('api.services.slots', [$service, 'date' => $date]))->assertOk()->json('data'), 'label');
    }

    private function book(User $user, Service $service, string $time, array $extra = []): TestResponse
    {
        return $this->actingAs($user)->post(route('bookings.store'), array_merge([
            'service_id' => $service->id,
            'starts_at' => $this->at($time),
            'purpose' => 'Employment requirement (synthetic).',
        ], $extra));
    }

    public function test_slots_follow_working_hours_and_skip_the_lunch_break(): void
    {
        $service = $this->service($this->staff());
        $times = $this->slotTimes($this->resident(), $service);

        $this->assertSame('8:00 AM', $times[0]);
        $this->assertSame('4:30 PM', end($times));
        $this->assertCount(16, $times);
        $this->assertNotContains('12:00 PM', $times);
        $this->assertNotContains('12:30 PM', $times);
    }

    public function test_slot_listing_never_reveals_staff(): void
    {
        $staff = $this->staff('Secret Staffer');
        $service = $this->service($staff);

        $response = $this->actingAs($this->resident())->getJson(route('api.services.slots', [$service, 'date' => self::MONDAY]))->assertOk();

        $this->assertStringNotContainsString($staff->id, $response->getContent());
        $this->assertStringNotContainsString('Secret Staffer', $response->getContent());
        $this->assertSame(['starts_at', 'ends_at', 'label'], array_keys($response->json('data.0')));
    }

    public function test_past_times_closed_days_weekends_absences_and_the_horizon_offer_no_slots(): void
    {
        $staff = $this->staff();
        $service = $this->service($staff);
        $resident = $this->resident();

        $this->travelTo(CarbonImmutable::parse(self::MONDAY.' 09:10', 'Asia/Manila'));
        $this->assertSame('9:30 AM', $this->slotTimes($resident, $service)[0]);

        $this->assertSame([], $this->slotTimes($resident, $service, '2026-12-13'), 'yesterday');
        $this->assertSame([], $this->slotTimes($resident, $service, '2026-12-19'), 'Saturday: no hours');
        $this->assertSame([], $this->slotTimes($resident, $service, '2027-02-01'), 'beyond the booking horizon');

        OfficeClosure::query()->create(['date' => '2026-12-15', 'reason' => 'Holiday']);
        $this->actingAs($resident)->getJson(route('api.services.slots', [$service, 'date' => '2026-12-15']))
            ->assertOk()->assertJsonPath('bookable_date', false)->assertJsonCount(0, 'data');

        StaffUnavailability::query()->create([
            'staff_id' => $staff->id, 'reason' => 'Sick leave', 'created_by' => $staff->id,
            'starts_at' => CarbonImmutable::parse('2026-12-16 08:00', 'Asia/Manila'),
            'ends_at' => CarbonImmutable::parse('2026-12-16 13:00', 'Asia/Manila'),
        ]);
        $this->assertSame('1:00 PM', $this->slotTimes($resident, $service, '2026-12-16')[0]);
    }

    public function test_verified_resident_books_and_is_routed_to_assigned_staff(): void
    {
        $staff = $this->staff();
        $service = $this->service($staff);
        $user = $this->resident();

        $this->book($user, $service, '09:00')->assertRedirect();

        $appointment = Appointment::query()->sole();
        $this->assertSame(Appointment::CONFIRMED, $appointment->status);
        $this->assertSame($staff->id, $appointment->assigned_staff_id);
        $this->assertSame($user->resident->id, $appointment->resident_id);
        $this->assertSame($user->id, $appointment->booked_by);
        $this->assertMatchesRegularExpression('/^BK-[A-Z0-9]{8}$/', $appointment->reference);
        $this->assertTrue($appointment->ends_at->equalTo($appointment->starts_at->addMinutes(30)));
        $this->assertTrue(AuditEvent::query()->where('action', 'appointment.booked')->where('resource_id', $appointment->id)->where('to_status', 'confirmed')->exists());

        $this->assertTrue(InAppNotification::query()->where('user_id', $user->id)->where('type', 'appointment.confirmed')->exists());
        $this->assertTrue(InAppNotification::query()->where('user_id', $staff->id)->where('type', 'appointment.assigned')->exists());

        $this->assertNotContains('9:00 AM', $this->slotTimes($user, $service));
    }

    public function test_routing_prefers_the_staff_member_with_the_lowest_load_that_day(): void
    {
        $busy = $this->staff('A Busy');
        $free = $this->staff('B Free');
        $service = $this->service($busy, $free);
        Appointment::factory()->create([
            'service_id' => $service->id, 'assigned_staff_id' => $busy->id,
            'starts_at' => CarbonImmutable::parse(self::MONDAY.' 15:00', 'Asia/Manila'),
            'ends_at' => CarbonImmutable::parse(self::MONDAY.' 15:30', 'Asia/Manila'),
        ]);

        $this->book($this->resident(), $service, '09:00')->assertRedirect();
        $this->book($this->resident(), $service, '09:00')->assertRedirect();

        $assigned = Appointment::query()->where('starts_at', $this->at('09:00'))->orderBy('created_at')->pluck('assigned_staff_id')->all();
        $this->assertSame([$free->id, $busy->id], $assigned, 'first to the idle staff member, then the other since B is taken at 9:00');

        $this->assertNotContains('9:00 AM', $this->slotTimes($this->resident(), $service), 'both staff are now busy at 9:00');
    }

    public function test_staff_cannot_be_double_booked_across_different_services(): void
    {
        $staff = $this->staff();
        $clearance = $this->service($staff);
        $indigency = $this->service($staff);

        $this->book($this->resident(), $clearance, '10:00')->assertRedirect();

        $this->assertNotContains('10:00 AM', $this->slotTimes($this->resident(), $indigency));
        $this->book($this->resident(), $indigency, '10:00')->assertSessionHasErrors('starts_at');
        $this->assertSame(1, Appointment::query()->count());
    }

    public function test_losing_the_race_for_the_last_slot_is_a_conflict(): void
    {
        $service = $this->service($this->staff());
        $this->book($this->resident(), $service, '11:30')->assertRedirect();

        $this->book($this->resident(), $service, '11:30')->assertSessionHasErrors('starts_at');
        $this->actingAs($this->resident())->postJson(route('bookings.store'), [
            'service_id' => $service->id, 'starts_at' => $this->at('11:30'), 'purpose' => 'Synthetic purpose.',
        ])->assertStatus(409)->assertJsonValidationErrors('starts_at');

        $this->assertSame(1, Appointment::query()->count());
    }

    public function test_database_rejects_overlapping_active_appointments_for_one_staff_member(): void
    {
        $staff = $this->staff();
        $service = $this->service($staff);
        $start = CarbonImmutable::parse(self::MONDAY.' 09:00', 'Asia/Manila');
        $existing = Appointment::factory()->create(['service_id' => $service->id, 'assigned_staff_id' => $staff->id, 'starts_at' => $start, 'ends_at' => $start->addMinutes(30)]);

        try {
            DB::transaction(fn () => Appointment::factory()->create(['service_id' => $service->id, 'assigned_staff_id' => $staff->id, 'starts_at' => $start->addMinutes(15), 'ends_at' => $start->addMinutes(45)]));
            $this->fail('Overlap was accepted.');
        } catch (QueryException $e) {
            $this->assertSame('23P01', $e->getCode());
        }

        // Back-to-back is fine, and a cancelled appointment frees the time.
        Appointment::factory()->create(['service_id' => $service->id, 'assigned_staff_id' => $staff->id, 'starts_at' => $start->addMinutes(30), 'ends_at' => $start->addMinutes(60)]);
        $existing->forceFill(['status' => Appointment::CANCELLED])->save();
        Appointment::factory()->create(['service_id' => $service->id, 'assigned_staff_id' => $staff->id, 'starts_at' => $start, 'ends_at' => $start->addMinutes(30)]);
        $this->assertSame(3, Appointment::query()->count());
    }

    public function test_only_offered_slots_can_be_booked(): void
    {
        $service = $this->service($this->staff());
        $user = $this->resident();

        $this->book($user, $service, '08:10')->assertSessionHasErrors('starts_at');
        $this->book($user, $service, '12:00')->assertSessionHasErrors('starts_at');
        $this->book($user, $service, '06:00')->assertSessionHasErrors('starts_at');
        $this->book($user, $service, '09:00', ['starts_at' => 'tomorrow'])->assertSessionHasErrors('starts_at');

        $this->assertSame(0, Appointment::query()->count());
    }

    public function test_services_without_staff_or_inactive_cannot_be_booked(): void
    {
        $unstaffed = $this->service();
        $inactive = $this->service($this->staff());
        $inactive->forceFill(['active' => false])->save();
        $user = $this->resident();

        $this->book($user, $unstaffed, '09:00')->assertSessionHasErrors('starts_at');
        $this->book($user, $inactive, '09:00')->assertSessionHasErrors('service_id');
        $this->actingAs($user)->getJson(route('api.services.slots', [$inactive, 'date' => self::MONDAY]))->assertNotFound();

        $this->actingAs($user)->getJson(route('api.services.index'))->assertOk()
            ->assertJsonPath('data.0.bookable', false)
            ->assertJsonCount(1, 'data');
        $this->assertSame(0, Appointment::query()->count());
    }

    public function test_resident_cannot_hold_two_appointments_at_the_same_time(): void
    {
        $clearance = $this->service($this->staff());
        $indigency = $this->service($this->staff());
        $user = $this->resident();

        $this->book($user, $clearance, '09:00')->assertRedirect();
        $this->book($user, $indigency, '09:00')->assertSessionHasErrors('starts_at');

        $this->assertSame(1, Appointment::query()->count());
    }

    public function test_only_verified_residents_can_book(): void
    {
        $service = $this->service($this->staff());

        $this->book($this->resident(Resident::PENDING), $service, '09:00')->assertForbidden();
        $this->book(User::factory()->withRole(Role::Secretary)->withTwoFactor()->create(), $service, '09:00')->assertForbidden();
        $this->actingAs($this->resident(Resident::PENDING))->get(route('bookings.create'))->assertForbidden();

        $this->assertSame(0, Appointment::query()->count());
    }

    public function test_resident_identity_comes_from_the_session_not_the_payload(): void
    {
        $service = $this->service($this->staff());
        $user = $this->resident();
        $other = $this->resident();

        $this->book($user, $service, '09:00', ['resident_id' => $other->resident->id, 'assigned_staff_id' => $other->id])->assertRedirect();

        $appointment = Appointment::query()->sole();
        $this->assertSame($user->resident->id, $appointment->resident_id);
        $this->assertNotSame($other->id, $appointment->assigned_staff_id);
    }

    public function test_duplicate_submission_with_the_same_idempotency_key_books_once(): void
    {
        $service = $this->service($this->staff());
        $user = $this->resident();

        $this->book($user, $service, '09:00')->assertRedirect(); // warm-up without key is fine
        $headers = ['Idempotency-Key' => 'abc-123'];
        $payload = ['service_id' => $service->id, 'starts_at' => $this->at('10:00'), 'purpose' => 'Synthetic purpose.'];

        $first = $this->actingAs($user)->withHeaders($headers)->post(route('bookings.store'), $payload);
        $second = $this->actingAs($user)->withHeaders($headers)->post(route('bookings.store'), $payload);

        $first->assertRedirect();
        $this->assertSame($first->headers->get('Location'), $second->headers->get('Location'));
        $this->assertSame(2, Appointment::query()->count());
    }

    public function test_residents_see_only_their_own_bookings(): void
    {
        $service = $this->service($this->staff());
        $owner = $this->resident();
        $other = $this->resident();
        $this->book($owner, $service, '09:00');
        $appointment = Appointment::query()->sole();

        $this->actingAs($owner)->get(route('bookings.show', $appointment))->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page->component('bookings/show')->where('appointment.reference', $appointment->reference));
        $this->actingAs($owner)->get(route('bookings.index'))->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page->component('bookings/index')->has('upcoming', 1));

        $this->actingAs($other)->get(route('bookings.show', $appointment))->assertNotFound();
        $this->actingAs($other)->post(route('bookings.cancel', $appointment), ['version' => 1])->assertNotFound();
        $this->actingAs($other)->get(route('bookings.index'))->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page->has('upcoming', 0)->has('past', 0));
        $this->assertSame(Appointment::CONFIRMED, $appointment->fresh()->status);
    }

    public function test_resident_cancels_own_future_appointment_and_the_slot_frees_up(): void
    {
        $staff = $this->staff();
        $service = $this->service($staff);
        $user = $this->resident();
        $this->book($user, $service, '09:00');
        $appointment = Appointment::query()->sole();

        $this->actingAs($user)->post(route('bookings.cancel', $appointment), ['version' => 1, 'reason' => 'Schedule conflict'])->assertRedirect();

        $appointment->refresh();
        $this->assertSame(Appointment::CANCELLED, $appointment->status);
        $this->assertSame(2, $appointment->version);
        $this->assertTrue(AuditEvent::query()->where('action', 'appointment.cancelled')->where('reason_code', 'by_resident')->exists());
        $this->assertTrue(InAppNotification::query()->where('user_id', $staff->id)->where('type', 'appointment.cancelled')->exists());
        $this->assertContains('9:00 AM', $this->slotTimes($user, $service));

        // Stale version: already cancelled.
        $this->actingAs($user)->post(route('bookings.cancel', $appointment), ['version' => 1])->assertStatus(409);
    }

    public function test_started_appointments_cannot_be_cancelled_by_the_resident(): void
    {
        $service = $this->service($this->staff());
        $user = $this->resident();
        $this->book($user, $service, '09:00');
        $appointment = Appointment::query()->sole();

        $this->travelTo(CarbonImmutable::parse(self::MONDAY.' 09:05', 'Asia/Manila'));
        $this->actingAs($user)->post(route('bookings.cancel', $appointment), ['version' => 1])->assertSessionHasErrors('reason');
        $this->assertSame(Appointment::CONFIRMED, $appointment->fresh()->status);
    }

    public function test_home_shows_upcoming_appointments_and_bookable_service_tiles(): void
    {
        $service = $this->service($this->staff());
        $service->forceFill(['code' => 'SVC-001'])->save();
        $user = $this->resident();
        $this->book($user, $service, '09:00');

        $this->actingAs($user)->get(route('home.show'))
            ->assertOk()
            ->assertSee(Appointment::query()->sole()->reference)
            ->assertSee('/bookings/create?service=SVC-001', false)
            ->assertSee('Book an appointment');
    }
}
