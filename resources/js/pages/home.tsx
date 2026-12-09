import { Head, Link, usePage } from '@inertiajs/react';
import StatusBadge from '@/components/status-badge';

type Props = {
    resident: { reference: string; residency_status: string } | null;
    work: { pendingResidents: number | null };
};

function VerificationBanner({
    resident,
}: {
    resident: NonNullable<Props['resident']>;
}) {
    if (resident.residency_status === 'verified') {
        return null;
    }

    const rejected = resident.residency_status === 'rejected';

    return (
        <section
            aria-labelledby="verification-heading"
            className={
                rejected
                    ? 'rounded-xl bg-red-50 p-4 text-red-950'
                    : 'rounded-xl bg-amber-50 p-4 text-amber-950'
            }
        >
            <div className="flex items-center justify-between gap-3">
                <h2 id="verification-heading" className="font-semibold">
                    Residency verification
                </h2>
                <StatusBadge status={resident.residency_status} />
            </div>
            <p className="mt-2 text-sm">
                {rejected
                    ? 'Your registration could not be verified. Please visit the barangay hall for help.'
                    : 'Barangay staff need to verify your residency before you can request certificates. Bring a valid ID to the barangay hall and quote your reference.'}
            </p>
            <p className="mt-1 text-sm font-medium">
                Reference: {resident.reference}
            </p>
        </section>
    );
}

export default function Home({ resident, work }: Props) {
    const { auth } = usePage().props;

    return (
        <>
            <Head title="Home" />
            <div className="mx-auto grid w-full max-w-3xl gap-4 p-4">
                <h1 className="text-xl font-semibold">
                    Welcome, {auth.user.name}
                </h1>

                {resident && <VerificationBanner resident={resident} />}

                {work.pendingResidents !== null && (
                    <section
                        aria-labelledby="work-heading"
                        className="rounded-xl border p-4"
                    >
                        <h2 id="work-heading" className="font-semibold">
                            Your work
                        </h2>
                        <Link
                            href="/staff/residents?status=pending"
                            className="mt-2 flex min-h-11 items-center justify-between rounded-lg bg-muted/50 px-3"
                        >
                            <span>Registrations awaiting verification</span>
                            <span className="text-lg font-semibold">
                                {work.pendingResidents}
                            </span>
                        </Link>
                    </section>
                )}

                {!auth.user.is_staff && (
                    <section
                        aria-labelledby="services-heading"
                        className="rounded-xl border p-4"
                    >
                        <h2 id="services-heading" className="font-semibold">
                            Services
                        </h2>
                        <p className="mt-1 text-sm text-muted-foreground">
                            Certificate requests and concern reporting will
                            appear here.
                        </p>
                    </section>
                )}
            </div>
        </>
    );
}
