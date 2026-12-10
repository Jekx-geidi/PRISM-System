@php
    // PRD R15: a tile links to booking only while its service is bookable (active, staff assigned).
    $canBook = $bookableCodes !== [];
    $tile = fn (string $icon, string $label, ?string $code, string $soon) => $code !== null && in_array($code, $bookableCodes, true)
        ? ['icon' => $icon, 'label' => $label, 'href' => '/bookings/create?service='.$code, 'hint' => 'Book']
        : ['icon' => $icon, 'label' => $label, 'unavailable' => $soon];
    $soon = 'Appointments for this service are not available right now.';
    $services = [
        $tile('file-plus-2', 'Clearance', 'SVC-001', $soon),
        $tile('file-text', 'Residency', 'SVC-002', $soon),
        $tile('shield-check', 'Indigency', 'SVC-003', $soon),
        $tile('user-round', 'Barangay ID', null, 'Barangay ID is not available in this pilot yet.'),
        $tile('file-text', 'Business Clearance', 'SVC-006', $soon),
        $tile('bell', 'First-Time Jobseeker', 'SVC-004', $soon),
        $tile('user-round', 'Blotter Booking', null, 'Confidential blotter appointment booking is not available in this pilot yet.'),
        $canBook
            ? ['icon' => 'chevron-right', 'label' => 'More services', 'href' => '/bookings/create', 'hint' => 'All services']
            : ['icon' => 'chevron-right', 'label' => 'More services', 'unavailable' => 'No services can be booked right now.'],
    ];
    $quick = [
        ['icon' => 'file-warning', 'label' => 'Report a Concern', 'unavailable' => 'Concern reporting is not available in this pilot yet.'],
        ['icon' => 'hourglass', 'label' => 'My Bookings', 'href' => '/bookings', 'hint' => 'Your appointments'],
        ['icon' => 'search', 'label' => 'Ask PRISMS AI', 'unavailable' => 'PRISMS AI is not available in this pilot yet.'],
    ];
@endphp
<x-layouts.resident title="Home">
    <div class="mx-auto grid w-full max-w-6xl gap-6">
        @include('home.greeting')

        @if ($resident && $resident['residency_status'] !== 'verified')
            @php $rejected = $resident['residency_status'] === 'rejected'; @endphp
            <section aria-labelledby="verification-heading"
                     class="grid gap-2 rounded-2xl border p-4 {{ $rejected ? 'border-red-200 bg-red-50 text-red-950' : 'border-amber-200 bg-amber-50 text-amber-950' }}">
                <div class="flex items-center justify-between gap-3">
                    <h2 id="verification-heading" class="font-semibold">Residency verification</h2>
                    <x-status-badge :status="$resident['residency_status']" />
                </div>
                <p class="text-sm">
                    {{ $rejected
                        ? 'Your registration could not be verified. Please visit the barangay hall for help.'
                        : 'Bring a valid ID to the barangay hall and quote your reference. You can request certificates once verified.' }}
                </p>
                <p class="text-sm font-semibold">Reference: {{ $resident['reference'] }}</p>
            </section>
        @endif

        <div aria-disabled="true" title="Service search will be available when appointment booking is configured."
             class="flex h-11 cursor-not-allowed items-center gap-2 rounded-xl bg-emerald-950/6 px-3 text-sm text-slate-600 dark:bg-emerald-50/10 dark:text-slate-300">
            <x-lucide-search class="size-4 text-brand-green" aria-hidden="true" />
            Search barangay services…
        </div>

        <section class="relative grid min-h-44 content-end overflow-hidden rounded-2xl bg-brand-deep p-4 text-white shadow-sm">
            <img src="/images/barangay-hall.jpg" alt="Barangay Paknaan hall" class="absolute inset-0 h-full w-full object-cover opacity-45">
            <div class="absolute inset-0 bg-linear-to-r from-brand-deep via-brand-deep/80 to-brand-deep/15"></div>
            <span class="absolute top-4 right-3 grid size-24 place-items-center sm:right-8 sm:size-32">
                <x-brand-mark :size="120" variant="paknaan" class="size-full" />
            </span>
            <div class="relative">
                <p class="text-xs font-semibold tracking-wide text-brand-lime uppercase">Serbisyo para sa tanan</p>
                <h2 class="mt-1 max-w-56 text-xl leading-tight font-bold">Maayong adlaw, Ka Paknaan!</h2>
                <p class="mt-1 max-w-64 text-xs text-white/80">Your barangay services, now at your fingertips.</p>
                @if ($canBook)
                    <a href="/bookings/create" class="tap mt-4 inline-flex min-h-11 w-fit items-center rounded-full bg-white px-5 text-xs font-semibold text-brand-deep focus-visible:ring-2 focus-visible:ring-brand-lime focus-visible:outline-none">Book an appointment</a>
                @else
                    <span class="mt-4 inline-flex w-fit rounded-full bg-white px-5 py-2 text-xs font-semibold text-brand-deep">Appointments coming soon</span>
                @endif
            </div>
        </section>

        <section aria-labelledby="services-heading" class="grid gap-3">
            <h2 id="services-heading" class="font-semibold">Barangay Services</h2>
            <div class="grid grid-cols-4 gap-2">
                @foreach ($services as $item)
                    @include('home.action-tile', $item)
                @endforeach
            </div>
        </section>

        <section aria-labelledby="quick-heading" class="grid gap-3">
            <h2 id="quick-heading" class="font-semibold">Quick actions</h2>
            <div class="grid grid-cols-2 gap-3 sm:grid-cols-3">
                @foreach ($quick as $item)
                    @include('home.action-tile', $item)
                @endforeach
            </div>
        </section>

        <section aria-labelledby="appointments-heading" class="grid gap-3">
            <h2 id="appointments-heading" class="font-semibold">Upcoming appointments</h2>
            @forelse ($upcomingAppointments as $appointment)
                @if ($loop->first) <ul class="grid gap-2"> @endif
                <li>
                    <a href="/bookings/{{ $appointment['id'] }}"
                       class="tap flex min-h-14 items-center justify-between gap-3 rounded-2xl border bg-card p-4 hover:border-brand-green/50 focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none">
                        <span class="grid min-w-0">
                            <span class="truncate font-medium">{{ $appointment['service'] }}</span>
                            <span class="text-xs text-muted-foreground">{{ \App\Support\Display::dateTime($appointment['starts_at']) }} · {{ $appointment['reference'] }}</span>
                        </span>
                        <x-status-badge :status="$appointment['status']" />
                    </a>
                </li>
                @if ($loop->last) </ul> @endif
            @empty
                <x-empty-state title="No upcoming appointments">Your confirmed barangay appointments will appear here.</x-empty-state>
            @endforelse
        </section>

        <section aria-labelledby="recent-heading" class="grid gap-3">
            <div class="flex items-center justify-between">
                <h2 id="recent-heading" class="font-semibold">Existing document requests</h2>
                @if (count($recentRequests) > 0)
                    <a href="/certificates" class="text-sm font-medium text-brand-green underline-offset-4 hover:underline">View history</a>
                @endif
            </div>
            @forelse ($recentRequests as $request)
                @if ($loop->first) <ul class="grid gap-2"> @endif
                <li>
                    <a href="/certificates/{{ $request['id'] }}"
                       class="tap flex min-h-14 items-center justify-between gap-3 rounded-2xl border bg-card p-4 hover:border-brand-green/50 focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none">
                        <span class="grid min-w-0">
                            <span class="truncate font-medium">{{ $request['type'] }}</span>
                            <span class="text-xs text-muted-foreground">{{ $request['reference'] }} · {{ \App\Support\Display::date($request['created_at']) }}</span>
                        </span>
                        <x-status-badge :status="$request['status']" />
                    </a>
                </li>
                @if ($loop->last) </ul> @endif
            @empty
                <x-empty-state title="No existing document requests">Existing certificate requests will show up here.</x-empty-state>
            @endforelse
        </section>

        <section aria-labelledby="announcements-heading" class="grid gap-3">
            <h2 id="announcements-heading" class="font-semibold">Barangay Announcements</h2>
            <div class="rounded-xl border border-dashed bg-card p-4 text-sm text-muted-foreground">No announcements have been published yet.</div>
        </section>
    </div>
</x-layouts.resident>
