@php
    $queueCopy = [
        'pending_residents' => ['Residents to verify', '/staff/residents?status=pending', 'users'],
        'certificates_submitted' => ['Requests to review', '/staff/certificates?status=submitted', 'clipboard-check'],
        'certificates_approved' => ['Approved, ready to issue', '/staff/certificates?status=approved', 'stamp'],
        'certificates_under_review' => ['Awaiting your approval', '/staff/certificates?status=under_review', 'hourglass'],
    ];
@endphp
<x-layouts.app title="Home">
    <div class="mx-auto grid w-full max-w-6xl gap-6 px-4 py-6 lg:px-7 lg:py-7">
        @include('home.greeting')

        @if (count($queues) > 0)
            <section aria-labelledby="queues-heading" class="grid gap-3">
                <h2 id="queues-heading" class="font-semibold">Your queues</h2>
                <ul class="grid gap-3">
                    @foreach ($queues as $queue)
                        @continue(! isset($queueCopy[$queue['key']]))
                        @php [$label, $href, $icon] = $queueCopy[$queue['key']]; @endphp
                        <li>
                            <a href="{{ $href }}" class="tap flex min-h-16 items-center gap-4 rounded-2xl border bg-card p-4 hover:border-brand-green/50 focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none">
                                <span class="grid size-11 shrink-0 place-items-center rounded-xl bg-accent text-accent-foreground">
                                    <x-dynamic-component :component="'lucide-'.$icon" class="size-5" aria-hidden="true" />
                                </span>
                                <span class="flex-1 font-medium">{{ $label }}</span>
                                <span class="min-w-10 rounded-full px-3 py-1 text-center text-lg font-bold {{ $queue['count'] > 0 ? 'bg-brand-green text-white' : 'bg-slate-100 text-slate-600' }}">{{ $queue['count'] }}</span>
                                <x-lucide-chevron-right class="size-4 text-muted-foreground" aria-hidden="true" />
                            </a>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endif

        @if ($accounts)
            <section aria-labelledby="accounts-heading" class="grid gap-3">
                <h2 id="accounts-heading" class="font-semibold">Accounts</h2>
                <div class="grid grid-cols-2 gap-3">
                    <div class="rounded-2xl border bg-card p-4">
                        <p class="text-3xl font-bold">{{ $accounts['staff'] }}</p>
                        <p class="text-sm text-muted-foreground">Active staff</p>
                    </div>
                    <div class="rounded-2xl border bg-card p-4">
                        <p class="text-3xl font-bold">{{ $accounts['disabled'] }}</p>
                        <p class="text-sm text-muted-foreground">Disabled accounts</p>
                    </div>
                </div>
                <a href="/admin/users" class="inline-flex h-12 items-center justify-center gap-2 rounded-xl bg-primary px-4 font-semibold text-primary-foreground focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 focus-visible:outline-none">
                    <x-lucide-shield-check class="size-5" aria-hidden="true" /> Manage accounts
                </a>
            </section>
        @endif

        @if ($isCouncilor && count($queues) === 0)
            <x-empty-state title="No assigned work yet">Concerns and projects assigned to your committee will appear here.</x-empty-state>
        @endif
    </div>
</x-layouts.app>
