import { Form, Head, Link } from '@inertiajs/react';
import ResidentController from '@/actions/App/Http/Controllers/Staff/ResidentController';
import EmptyState from '@/components/empty-state';
import Heading from '@/components/heading';
import Pagination from '@/components/pagination';
import StatusBadge from '@/components/status-badge';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import type { Paginated } from '@/types/pagination';

type ResidentRow = {
    id: string;
    reference: string;
    given_name: string;
    family_name: string;
    residency_status: string;
    has_account: boolean;
    household: { reference: string; purok: string } | null;
};

type Props = {
    residents: Paginated<ResidentRow>;
    filters: { q: string; status: string | null };
};

export default function ResidentsIndex({ residents, filters }: Props) {
    return (
        <>
            <Head title="Resident registry" />
            <div className="mx-auto w-full max-w-3xl p-4">
                <div className="flex items-start justify-between gap-4">
                    <Heading
                        title="Resident registry"
                        description="Search, verify and link resident records."
                    />
                    <Button asChild>
                        <Link href={ResidentController.create.url()}>
                            New record
                        </Link>
                    </Button>
                </div>

                <Form
                    {...ResidentController.index.form()}
                    options={{ preserveState: true }}
                    className="mb-4 grid gap-3 sm:grid-cols-[1fr_auto_auto] sm:items-end"
                >
                    <div className="grid gap-2">
                        <Label htmlFor="q">Name or reference</Label>
                        <Input
                            id="q"
                            name="q"
                            type="search"
                            defaultValue={filters.q}
                        />
                    </div>
                    <div className="grid gap-2">
                        <Label htmlFor="status">Status</Label>
                        <select
                            id="status"
                            name="status"
                            defaultValue={filters.status ?? ''}
                            className="h-11 rounded-md border bg-background px-3 text-base"
                        >
                            <option value="">All</option>
                            <option value="pending">Pending</option>
                            <option value="verified">Verified</option>
                            <option value="rejected">Rejected</option>
                        </select>
                    </div>
                    <Button type="submit" className="h-11">
                        Search
                    </Button>
                </Form>

                {residents.data.length === 0 ? (
                    <EmptyState title="No matching residents">
                        Try a different name or reference.
                    </EmptyState>
                ) : (
                    <ul className="divide-y rounded-xl border">
                        {residents.data.map((r) => (
                            <li key={r.id}>
                                <Link
                                    href={ResidentController.show.url(r.id)}
                                    className="flex min-h-14 items-center justify-between gap-3 p-4 hover:bg-muted/50 focus-visible:bg-muted/50"
                                >
                                    <span className="grid">
                                        <span className="font-medium">
                                            {r.family_name}, {r.given_name}
                                        </span>
                                        <span className="text-sm text-muted-foreground">
                                            {r.reference}
                                            {r.household &&
                                                ` · ${r.household.purok}`}
                                            {r.has_account && ' · has account'}
                                        </span>
                                    </span>
                                    <StatusBadge status={r.residency_status} />
                                </Link>
                            </li>
                        ))}
                    </ul>
                )}

                <Pagination page={residents} />
            </div>
        </>
    );
}
