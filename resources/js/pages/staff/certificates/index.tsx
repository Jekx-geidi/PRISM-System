import { Form, Head, Link } from '@inertiajs/react';
import CertificateReviewController from '@/actions/App/Http/Controllers/Staff/CertificateReviewController';
import EmptyState from '@/components/empty-state';
import Heading from '@/components/heading';
import Pagination from '@/components/pagination';
import StatusBadge, { statusLabel } from '@/components/status-badge';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { formatDate } from '@/lib/datetime';
import type { Paginated } from '@/types/pagination';

type Row = {
    id: string;
    reference: string;
    type: string;
    requester: string;
    status: string;
    created_at: string | null;
};

type Props = {
    requests: Paginated<Row>;
    filters: { status: string; q: string };
    statuses: string[];
};

export default function CertificateQueue({
    requests,
    filters,
    statuses,
}: Props) {
    return (
        <>
            <Head title="Certificate requests" />
            <div className="mx-auto w-full max-w-3xl p-4">
                <Heading
                    title="Certificate requests"
                    description="Oldest first. Open a request to review it."
                />

                <Form
                    {...CertificateReviewController.index.form()}
                    options={{ preserveState: true }}
                    className="mb-4 grid gap-3 sm:grid-cols-[1fr_auto_auto] sm:items-end"
                >
                    <div className="grid gap-2">
                        <Label htmlFor="q">Reference</Label>
                        <Input
                            id="q"
                            name="q"
                            type="search"
                            placeholder="CRQ-"
                            defaultValue={filters.q}
                        />
                    </div>
                    <div className="grid gap-2">
                        <Label htmlFor="status">Status</Label>
                        <select
                            id="status"
                            name="status"
                            defaultValue={filters.status}
                            className="h-11 rounded-md border bg-background px-3 text-base"
                        >
                            {statuses.map((s) => (
                                <option key={s} value={s}>
                                    {statusLabel(s)}
                                </option>
                            ))}
                        </select>
                    </div>
                    <Button type="submit" className="h-11">
                        Filter
                    </Button>
                </Form>

                {requests.data.length === 0 ? (
                    <EmptyState title="Nothing waiting here">
                        Try another status.
                    </EmptyState>
                ) : (
                    <ul className="grid gap-3">
                        {requests.data.map((r) => (
                            <li key={r.id}>
                                <Link
                                    href={CertificateReviewController.show.url(
                                        r.id,
                                    )}
                                    className="flex min-h-11 tap items-center justify-between gap-3 rounded-xl border p-4 hover:bg-accent focus-visible:ring-2 focus-visible:outline-none"
                                >
                                    <span className="grid">
                                        <span className="font-medium">
                                            {r.type}
                                        </span>
                                        <span className="text-sm text-muted-foreground">
                                            {r.requester} · {r.reference} ·{' '}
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
