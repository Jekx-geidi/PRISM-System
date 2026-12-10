import { Form, Head, Link } from '@inertiajs/react';
import { ChevronRight } from 'lucide-react';
import OfficeClosureController from '@/actions/App/Http/Controllers/Admin/OfficeClosureController';
import StaffScheduleController from '@/actions/App/Http/Controllers/Admin/StaffScheduleController';
import AdminTabs from '@/components/admin-tabs';
import EmptyState from '@/components/empty-state';
import Heading from '@/components/heading';
import InputError from '@/components/input-error';
import { statusLabel } from '@/components/status-badge';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';

type StaffRow = {
    id: string;
    name: string;
    roles: string[];
    services: string[];
    working_days: number[];
    absent_now: boolean;
};

type Closure = { id: string; date: string; reason: string };

type Props = { staff: StaffRow[]; closures: Closure[] };

const DAY_SHORT = ['', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];

export default function StaffIndex({ staff, closures }: Props) {
    return (
        <>
            <Head title="Staff schedules" />
            <div className="mx-auto grid w-full max-w-3xl gap-6 p-4">
                <AdminTabs />
                <Heading
                    title="Staff schedules"
                    description="Set working hours and absences. Staff without hours, or marked absent, receive no new appointments."
                />

                {staff.length === 0 ? (
                    <EmptyState title="No active staff accounts" />
                ) : (
                    <ul className="divide-y rounded-xl border">
                        {staff.map((m) => (
                            <li key={m.id}>
                                <Link
                                    href={StaffScheduleController.show.url(
                                        m.id,
                                    )}
                                    className="flex min-h-14 items-center justify-between gap-3 px-4 py-3 hover:bg-accent"
                                >
                                    <span className="grid gap-0.5">
                                        <span className="font-medium">
                                            {m.name}
                                            {m.absent_now && (
                                                <span className="ml-2 text-sm font-normal text-destructive">
                                                    Absent now
                                                </span>
                                            )}
                                        </span>
                                        <span className="text-sm text-muted-foreground">
                                            {m.roles
                                                .map(statusLabel)
                                                .join(', ')}
                                            {' · '}
                                            {m.working_days.length > 0
                                                ? m.working_days
                                                      .map((d) => DAY_SHORT[d])
                                                      .join(', ')
                                                : 'No working hours set'}
                                        </span>
                                        <span className="text-sm">
                                            {m.services.length > 0
                                                ? m.services.join(', ')
                                                : 'No services assigned'}
                                        </span>
                                    </span>
                                    <ChevronRight
                                        aria-hidden="true"
                                        className="size-4 shrink-0 text-muted-foreground"
                                    />
                                </Link>
                            </li>
                        ))}
                    </ul>
                )}

                <section
                    aria-labelledby="closures-heading"
                    className="grid gap-4 rounded-xl border p-4"
                >
                    <h2 id="closures-heading" className="font-semibold">
                        Office closures
                    </h2>
                    <p className="text-sm text-muted-foreground">
                        No appointments can be booked on these dates.
                    </p>

                    {closures.length > 0 && (
                        <ul className="divide-y rounded-lg border">
                            {closures.map((c) => (
                                <li
                                    key={c.id}
                                    className="flex items-center justify-between gap-3 px-3 py-2"
                                >
                                    <span className="text-sm">
                                        <span className="font-medium">
                                            {c.date}
                                        </span>{' '}
                                        · {c.reason}
                                    </span>
                                    <Form
                                        {...OfficeClosureController.destroy.form(
                                            c.id,
                                        )}
                                        disableWhileProcessing
                                    >
                                        <Button
                                            type="submit"
                                            variant="outline"
                                            className="h-11"
                                            aria-label={`Remove closure on ${c.date}`}
                                        >
                                            Remove
                                        </Button>
                                    </Form>
                                </li>
                            ))}
                        </ul>
                    )}

                    <Form
                        {...OfficeClosureController.store.form()}
                        disableWhileProcessing
                        resetOnSuccess
                        className="grid gap-3 sm:grid-cols-[12rem_1fr_auto] sm:items-end"
                    >
                        {({ errors }) => (
                            <>
                                <div className="grid gap-2">
                                    <Label htmlFor="closure-date">Date</Label>
                                    <Input
                                        id="closure-date"
                                        name="date"
                                        type="date"
                                        required
                                    />
                                    <InputError message={errors.date} />
                                </div>
                                <div className="grid gap-2">
                                    <Label htmlFor="closure-reason">
                                        Reason
                                    </Label>
                                    <Input
                                        id="closure-reason"
                                        name="reason"
                                        placeholder="e.g. Public holiday"
                                        required
                                    />
                                    <InputError message={errors.reason} />
                                </div>
                                <Button type="submit" className="h-11">
                                    Add closure
                                </Button>
                            </>
                        )}
                    </Form>
                </section>
            </div>
        </>
    );
}
