import { Head } from '@inertiajs/react';
import EmptyState from '@/components/empty-state';
import Heading from '@/components/heading';
import LogoutButton from '@/components/logout-button';
import StatusBadge from '@/components/status-badge';

type Props = {
    resident: {
        reference: string;
        given_name: string;
        family_name: string;
        birth_date: string | null;
        residency_status: string;
        household: { reference: string; purok: string } | null;
    } | null;
};

export default function ProfileShow({ resident }: Props) {
    return (
        <>
            <Head title="My profile" />
            <div className="mx-auto grid w-full max-w-xl gap-6 p-4">
                <Heading title="My profile" />
                {resident === null ? (
                    <EmptyState title="No resident record is linked to this account" />
                ) : (
                    <>
                        <div className="flex items-center justify-between gap-4 rounded-xl border p-4">
                            <div>
                                <p className="text-lg font-semibold">
                                    {resident.given_name} {resident.family_name}
                                </p>
                                <p className="text-sm text-muted-foreground">
                                    Reference {resident.reference}
                                </p>
                            </div>
                            <StatusBadge status={resident.residency_status} />
                        </div>

                        {resident.residency_status === 'pending' && (
                            <p className="rounded-xl bg-amber-50 p-4 text-sm text-amber-950">
                                Your residency is waiting for verification by
                                barangay staff. Bring a valid ID to the barangay
                                hall, quoting your reference number.
                            </p>
                        )}

                        <dl className="grid grid-cols-[auto_1fr] gap-x-4 gap-y-2 rounded-xl border p-4 text-sm">
                            <dt className="text-muted-foreground">
                                Birth date
                            </dt>
                            <dd>{resident.birth_date ?? 'Not recorded'}</dd>
                            <dt className="text-muted-foreground">Household</dt>
                            <dd>
                                {resident.household
                                    ? `${resident.household.reference} · ${resident.household.purok}`
                                    : 'Not linked'}
                            </dd>
                        </dl>

                        <section className="rounded-xl border p-4 text-sm">
                            <h2 className="mb-1 font-semibold">
                                Need a correction?
                            </h2>
                            <p className="text-muted-foreground">
                                Registry details can only be changed by the
                                barangay secretary. Visit the barangay hall with
                                supporting documents and your reference number.
                            </p>
                        </section>
                    </>
                )}
                <LogoutButton />
            </div>
        </>
    );
}
