import { Head, Link } from '@inertiajs/react';
import CertificateRequestController from '@/actions/App/Http/Controllers/CertificateRequestController';
import EmptyState from '@/components/empty-state';
import Heading from '@/components/heading';
import Pagination from '@/components/pagination';
import StatusBadge from '@/components/status-badge';
import { Button } from '@/components/ui/button';
import { formatDate } from '@/lib/datetime';
import type { Paginated } from '@/types/pagination';

type Row = {
    id: string;
    reference: string;
    type: string;
    status: string;
    created_at: string | null;
};

type Props = { requests: Paginated<Row>; canRequest: boolean };

export default function CertificatesIndex({ requests, canRequest }: Props) {
    return (
        <>
            <Head title="My requests" />
            <div className="mx-auto grid w-full max-w-xl gap-4 p-4">
                <div className="flex items-start justify-between gap-4">
                    <Heading
                        title="My requests"
                        description="Certificate requests and their status."
                    />
                    {canRequest && (
                        <Button asChild className="h-11">
                            <Link
                                href={CertificateRequestController.create.url()}
                            >
                                New request
                            </Link>
                        </Button>
                    )}
                </div>

                {!canRequest && (
                    <p className="rounded-xl border border-amber-300 bg-amber-50 p-4 text-sm text-amber-900">
                        You can request certificates once the barangay has
                        verified your residency. Visit the barangay hall if this
                        takes longer than expected.
                    </p>
                )}

                {requests.data.length === 0 ? (
                    <EmptyState title="No requests yet" />
                ) : (
                    <ul className="grid gap-3">
                        {requests.data.map((r) => (
                            <li key={r.id}>
                                <Link
                                    href={CertificateRequestController.show.url(
                                        r.id,
                                    )}
                                    className="flex min-h-11 tap items-center justify-between gap-3 rounded-xl border p-4 hover:bg-accent focus-visible:ring-2 focus-visible:outline-none"
                                >
                                    <span className="grid">
                                        <span className="font-medium">
                                            {r.type}
                                        </span>
                                        <span className="text-sm text-muted-foreground">
                                            {r.reference} ·{' '}
                                            {formatDate(r.created_at)}
                                        </span>
                                    </span>
                                    <StatusBadge status={r.status} />
                                </Link>
                            </li>
                        ))}
                    </ul>
                )}

                <Pagination page={requests} />
            </div>
        </>
    );
}
