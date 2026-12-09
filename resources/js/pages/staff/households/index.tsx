import { Form, Head } from '@inertiajs/react';
import HouseholdController from '@/actions/App/Http/Controllers/Staff/HouseholdController';
import EmptyState from '@/components/empty-state';
import Heading from '@/components/heading';
import InputError from '@/components/input-error';
import Pagination from '@/components/pagination';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import type { Paginated } from '@/types/pagination';

type HouseholdRow = {
    id: string;
    reference: string;
    purok: string;
    address: string;
    residents_count: number;
};

type Props = {
    households: Paginated<HouseholdRow>;
    filters: { q: string };
};

export default function HouseholdsIndex({ households, filters }: Props) {
    return (
        <>
            <Head title="Households" />
            <div className="mx-auto grid w-full max-w-3xl gap-6 p-4">
                <Heading
                    title="Households"
                    description="Create households, then link residents using the household reference."
                />

                <section
                    aria-labelledby="new-household"
                    className="rounded-xl border p-4"
                >
                    <h2 id="new-household" className="mb-3 font-semibold">
                        New household
                    </h2>
                    <Form
                        {...HouseholdController.store.form()}
                        disableWhileProcessing
                        resetOnSuccess
                        className="grid gap-3 sm:grid-cols-[1fr_2fr_auto] sm:items-end"
                    >
                        {({ errors }) => (
                            <>
                                <div className="grid gap-2">
                                    <Label htmlFor="purok">Purok</Label>
                                    <Input id="purok" name="purok" required />
                                    <InputError message={errors.purok} />
                                </div>
                                <div className="grid gap-2">
                                    <Label htmlFor="address">Address</Label>
                                    <Input
                                        id="address"
                                        name="address"
                                        required
                                    />
                                    <InputError message={errors.address} />
                                </div>
                                <Button type="submit" className="h-11">
                                    Add
                                </Button>
                            </>
                        )}
                    </Form>
                </section>

                <Form
                    {...HouseholdController.index.form()}
                    options={{ preserveState: true }}
                    className="flex items-end gap-3"
                >
                    <div className="grid flex-1 gap-2">
                        <Label htmlFor="q">Search households</Label>
                        <Input
                            id="q"
                            name="q"
                            type="search"
                            defaultValue={filters.q}
                        />
                    </div>
                    <Button type="submit" className="h-11">
                        Search
                    </Button>
                </Form>

                {households.data.length === 0 ? (
                    <EmptyState title="No households found" />
                ) : (
                    <ul className="divide-y rounded-xl border">
                        {households.data.map((h) => (
                            <li key={h.id} className="grid gap-0.5 p-4">
                                <span className="font-medium">
                                    {h.reference}
                                </span>
                                <span className="text-sm text-muted-foreground">
                                    {h.purok} · {h.address} ·{' '}
                                    {h.residents_count} resident(s)
                                </span>
                            </li>
                        ))}
                    </ul>
                )}

                <Pagination page={households} />
            </div>
        </>
    );
}
