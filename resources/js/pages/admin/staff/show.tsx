import { Form, Head, Link } from '@inertiajs/react';
import { ArrowLeft } from 'lucide-react';
import StaffScheduleController from '@/actions/App/Http/Controllers/Admin/StaffScheduleController';
import AdminTabs from '@/components/admin-tabs';
import Heading from '@/components/heading';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';

type Range = { start: string; end: string };

type Absence = {
    id: string;
    starts_at: string;
    ends_at: string;
    reason: string;
};

type Props = {
    member: { id: string; name: string };
    hours: Record<string, Range[]>;
    absences: Absence[];
    rangesPerDay: number;
};

const DAYS = [
    [1, 'Monday'],
    [2, 'Tuesday'],
    [3, 'Wednesday'],
    [4, 'Thursday'],
    [5, 'Friday'],
    [6, 'Saturday'],
    [7, 'Sunday'],
] as const;

export default function StaffShow({
    member,
    hours,
    absences,
    rangesPerDay,
}: Props) {
    return (
        <>
            <Head title={`Schedule · ${member.name}`} />
            <div className="mx-auto grid w-full max-w-3xl gap-6 p-4">
                <AdminTabs />
                <Link
                    href={StaffScheduleController.index.url()}
                    className="inline-flex min-h-11 w-fit items-center gap-2 text-sm font-medium"
                >
                    <ArrowLeft aria-hidden="true" className="size-4" />
                    All staff
                </Link>
                <Heading
                    title={member.name}
                    description="Working hours are in Philippine time. Leave a gap between ranges for breaks such as lunch."
                />

                <section
                    aria-labelledby="hours-heading"
                    className="rounded-xl border p-4"
                >
                    <h2 id="hours-heading" className="mb-3 font-semibold">
                        Weekly working hours
                    </h2>
                    <Form
                        {...StaffScheduleController.updateHours.form(member.id)}
                        disableWhileProcessing
                        className="grid gap-4"
                    >
                        {({ errors }) => (
                            <>
                                {DAYS.map(([day, label]) => {
                                    const ranges = hours[day] ?? [];

                                    return (
                                        <fieldset
                                            key={day}
                                            className="grid gap-2"
                                        >
                                            <legend className="mb-1 text-sm font-medium">
                                                {label}
                                            </legend>
                                            {Array.from(
                                                { length: rangesPerDay },
                                                (_, i) => (
                                                    <div
                                                        key={i}
                                                        className="flex items-center gap-2"
                                                    >
                                                        <Label
                                                            htmlFor={`h-${day}-${i}-start`}
                                                            className="sr-only"
                                                        >
                                                            {label} range{' '}
                                                            {i + 1} start
                                                        </Label>
                                                        <Input
                                                            id={`h-${day}-${i}-start`}
                                                            type="time"
                                                            name={`hours[${day}][${i}][start]`}
                                                            defaultValue={
                                                                ranges[i]
                                                                    ?.start ??
                                                                ''
                                                            }
                                                            className="h-11"
                                                        />
                                                        <span aria-hidden="true">
                                                            to
                                                        </span>
                                                        <Label
                                                            htmlFor={`h-${day}-${i}-end`}
                                                            className="sr-only"
                                                        >
                                                            {label} range{' '}
                                                            {i + 1} end
                                                        </Label>
                                                        <Input
                                                            id={`h-${day}-${i}-end`}
                                                            type="time"
                                                            name={`hours[${day}][${i}][end]`}
                                                            defaultValue={
                                                                ranges[i]
                                                                    ?.end ?? ''
                                                            }
                                                            className="h-11"
                                                        />
                                                    </div>
                                                ),
                                            )}
                                            <InputError
                                                message={
                                                    errors[`hours.${day}`] ??
                                                    Object.entries(errors).find(
                                                        ([k]) =>
                                                            k.startsWith(
                                                                `hours.${day}.`,
                                                            ),
                                                    )?.[1]
                                                }
                                            />
                                        </fieldset>
                                    );
                                })}
                                <InputError message={errors.hours} />
                                <Button type="submit" className="h-11">
                                    Save working hours
                                </Button>
                            </>
                        )}
                    </Form>
                </section>

                <section
                    aria-labelledby="absence-heading"
                    className="grid gap-4 rounded-xl border p-4"
                >
                    <h2 id="absence-heading" className="font-semibold">
                        Absences and leave
                    </h2>

                    {absences.length === 0 ? (
                        <p className="text-sm text-muted-foreground">
                            No current or upcoming absences.
                        </p>
                    ) : (
                        <ul className="divide-y rounded-lg border">
                            {absences.map((a) => (
                                <li
                                    key={a.id}
                                    className="flex items-center justify-between gap-3 px-3 py-2"
                                >
                                    <span className="text-sm">
                                        <span className="font-medium">
                                            {a.starts_at} to {a.ends_at}
                                        </span>{' '}
                                        · {a.reason}
                                    </span>
                                    <Form
                                        {...StaffScheduleController.destroyUnavailability.form(
                                            { staff: member.id, absence: a.id },
                                        )}
                                        disableWhileProcessing
                                    >
                                        <Button
                                            type="submit"
                                            variant="outline"
                                            className="h-11"
                                            aria-label={`Remove absence starting ${a.starts_at}`}
                                        >
                                            Remove
                                        </Button>
                                    </Form>
                                </li>
                            ))}
                        </ul>
                    )}

                    <Form
                        {...StaffScheduleController.storeUnavailability.form(
                            member.id,
                        )}
                        disableWhileProcessing
                        resetOnSuccess
                        className="grid gap-3"
                    >
                        {({ errors }) => (
                            <>
                                <div className="grid gap-3 sm:grid-cols-2">
                                    <div className="grid gap-2">
                                        <Label htmlFor="absence-start">
                                            From
                                        </Label>
                                        <Input
                                            id="absence-start"
                                            name="starts_at"
                                            type="datetime-local"
                                            required
                                        />
                                        <InputError
                                            message={errors.starts_at}
                                        />
                                    </div>
                                    <div className="grid gap-2">
                                        <Label htmlFor="absence-end">
                                            Until
                                        </Label>
                                        <Input
                                            id="absence-end"
                                            name="ends_at"
                                            type="datetime-local"
                                            required
                                        />
                                        <InputError message={errors.ends_at} />
                                    </div>
                                </div>
                                <div className="grid gap-2">
                                    <Label htmlFor="absence-reason">
                                        Reason
                                    </Label>
                                    <Input
                                        id="absence-reason"
                                        name="reason"
                                        placeholder="e.g. Sick leave"
                                        required
                                    />
                                    <InputError message={errors.reason} />
                                </div>
                                <Button type="submit" className="h-11">
                                    Add absence
                                </Button>
                            </>
                        )}
                    </Form>
                </section>
            </div>
        </>
    );
}
