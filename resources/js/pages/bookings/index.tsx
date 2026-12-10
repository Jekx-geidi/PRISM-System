import { Head, Link } from '@inertiajs/react';
import BookingController from '@/actions/App/Http/Controllers/BookingController';
import EmptyState from '@/components/empty-state';
import Heading from '@/components/heading';
import StatusBadge from '@/components/status-badge';
import { Button } from '@/components/ui/button';
import { formatDateTime } from '@/lib/datetime';

type Row = {
    id: string;
    reference: string;
    service: string;
    status: string;
    starts_at: string;
};

type Props = { upcoming: Row[]; past: Row[]; canBook: boolean };

function BookingList({ rows }: { rows: Row[] }) {
    return (
        <ul className="grid gap-3">
            {rows.map((r) => (
                <li key={r.id}>
                    <Link
                        href={BookingController.show.url(r.id)}
                        className="flex min-h-11 tap items-center justify-between gap-3 rounded-xl border p-4 hover:bg-accent focus-visible:ring-2 focus-visible:outline-none"
                    >
                        <span className="grid">
                            <span className="font-medium">{r.service}</span>
                            <span className="text-sm text-muted-foreground">
                                <time dateTime={r.starts_at}>
                                    {formatDateTime(r.starts_at)}
                                </time>{' '}
                                · {r.reference}
                            </span>
                        </span>
                        <StatusBadge status={r.status} />
                    </Link>
                </li>
            ))}
        </ul>
    );
}

/** UIS My Bookings: the resident's own appointments (PRD R15). */
export default function BookingsIndex({ upcoming, past, canBook }: Props) {
    return (
        <>
            <Head title="My bookings" />
            <div className="mx-auto grid w-full max-w-xl gap-4 p-4">
                <div className="flex items-start justify-between gap-4">
                    <Heading
                        title="My bookings"
                        description="Your appointments at the barangay hall."
                    />
                    {canBook && (
                        <Button asChild className="h-11">
                            <Link href={BookingController.create.url()}>
                                Book a service
                            </Link>
                        </Button>
                    )}
                </div>

                {!canBook && (
                    <p className="rounded-xl border border-amber-300 bg-amber-50 p-4 text-sm text-amber-900">
                        You can book appointments once the barangay has verified
                        your residency. Visit the barangay hall if this takes
                        longer than expected.
                    </p>
                )}

                <section
                    aria-labelledby="upcoming-heading"
                    className="grid gap-3"
                >
                    <h2 id="upcoming-heading" className="font-semibold">
                        Upcoming
                    </h2>
                    {upcoming.length === 0 ? (
                        <EmptyState title="No upcoming appointments" />
                    ) : (
                        <BookingList rows={upcoming} />
                    )}
                </section>

                {past.length > 0 && (
                    <section
                        aria-labelledby="past-heading"
                        className="grid gap-3"
                    >
                        <h2 id="past-heading" className="font-semibold">
                            Past and cancelled
                        </h2>
                        <BookingList rows={past} />
                    </section>
                )}
            </div>
        </>
    );
}
