import { Form, Head, Link } from '@inertiajs/react';
import { ArrowLeft } from 'lucide-react';
import BookingController from '@/actions/App/Http/Controllers/BookingController';
import Heading from '@/components/heading';
import InputError from '@/components/input-error';
import RequestTimeline from '@/components/request-timeline';
import type { TimelineEntry } from '@/components/request-timeline';
import StatusBadge from '@/components/status-badge';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { formatDateTime } from '@/lib/datetime';

type Props = {
    appointment: {
        id: string;
        reference: string;
        service: string;
        requirements: string;
        fee: string | null;
        purpose: string;
        status: string;
        starts_at: string;
        ends_at: string;
        version: number;
        can_cancel: boolean;
    };
    timeline: TimelineEntry[];
};

/** Resident appointment detail with cancellation (PRD R15, UF.md). */
export default function BookingsShow({ appointment: a, timeline }: Props) {
    return (
        <>
            <Head title={`Booking ${a.reference}`} />
            <div className="mx-auto grid w-full max-w-xl gap-5 p-4">
                <Link
                    href={BookingController.index.url()}
                    className="inline-flex min-h-11 w-fit items-center gap-2 text-sm font-medium"
                >
                    <ArrowLeft aria-hidden="true" className="size-4" />
                    My bookings
                </Link>

                <div className="flex items-start justify-between gap-4">
                    <Heading
                        title={a.service}
                        description={`Reference ${a.reference}`}
                    />
                    <StatusBadge status={a.status} />
                </div>

                <dl className="grid gap-3 rounded-xl border p-4 text-sm">
                    <div>
                        <dt className="font-medium">When</dt>
                        <dd>
                            <time dateTime={a.starts_at}>
                                {formatDateTime(a.starts_at)}
                            </time>
                        </dd>
                    </div>
                    <div>
                        <dt className="font-medium">Purpose</dt>
                        <dd className="break-words">{a.purpose}</dd>
                    </div>
                    <div>
                        <dt className="font-medium">Bring</dt>
                        <dd>{a.requirements}</dd>
                    </div>
                    {a.fee && (
                        <div>
                            <dt className="font-medium">Fee</dt>
                            <dd>{a.fee} (pay at the barangay hall)</dd>
                        </div>
                    )}
                </dl>

                <p className="text-sm text-muted-foreground">
                    Show your reference at the barangay hall. Please arrive a
                    few minutes early.
                </p>

                <section
                    aria-labelledby="history-heading"
                    className="grid gap-3"
                >
                    <h2 id="history-heading" className="font-semibold">
                        History
                    </h2>
                    <RequestTimeline entries={timeline} />
                </section>

                {a.can_cancel && (
                    <details className="rounded-xl border p-4">
                        <summary className="min-h-11 cursor-pointer py-2 font-medium">
                            Cancel this appointment
                        </summary>
                        <Form
                            {...BookingController.cancel.form(a.id)}
                            disableWhileProcessing
                            className="mt-3 grid gap-3"
                        >
                            {({ errors }) => (
                                <>
                                    <input
                                        type="hidden"
                                        name="version"
                                        value={a.version}
                                    />
                                    <div className="grid gap-2">
                                        <Label htmlFor="reason">
                                            Reason (optional)
                                        </Label>
                                        <Input
                                            id="reason"
                                            name="reason"
                                            maxLength={500}
                                        />
                                        <InputError message={errors.reason} />
                                    </div>
                                    <Button
                                        type="submit"
                                        variant="destructive"
                                        className="h-11"
                                    >
                                        Cancel appointment
                                    </Button>
                                </>
                            )}
                        </Form>
                    </details>
                )}
            </div>
        </>
    );
}
