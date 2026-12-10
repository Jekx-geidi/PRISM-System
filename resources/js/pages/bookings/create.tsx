import { Form, Head } from '@inertiajs/react';
import { useEffect, useState } from 'react';
import ServiceSlotController from '@/actions/App/Http/Controllers/Api/ServiceSlotController';
import BookingController from '@/actions/App/Http/Controllers/BookingController';
import EmptyState from '@/components/empty-state';
import Heading from '@/components/heading';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { useIdempotencyKey } from '@/hooks/use-idempotency-key';
import { ApiError, apiJson } from '@/lib/api';

type Service = {
    id: string;
    code: string;
    name: string;
    description: string;
    requirements_text: string;
    fee_text: string | null;
    duration_minutes: number;
};

type Slot = { starts_at: string; ends_at: string; label: string };

type SlotState =
    | { kind: 'idle' }
    | { kind: 'loading' }
    | { kind: 'error'; message: string }
    | { kind: 'ready'; slots: Slot[]; bookableDate: boolean };

type Props = {
    services: Service[];
    selectedService: string | null;
    minDate: string;
    maxDate: string;
};

/**
 * UIS Book a Service (PRD R15). The resident picks what and when; the server picks who.
 */
export default function BookingsCreate({
    services,
    selectedService,
    minDate,
    maxDate,
}: Props) {
    const [serviceId, setServiceId] = useState(selectedService ?? '');
    const [date, setDate] = useState('');
    const [slotState, setSlotState] = useState<SlotState>({ kind: 'idle' });
    const [reloadKey, setReloadKey] = useState(0);
    const { headers, rotate } = useIdempotencyKey();
    const selected = services.find((s) => s.id === serviceId);

    useEffect(() => {
        if (!serviceId || !date) {
            setSlotState({ kind: 'idle' });

            return;
        }

        let cancelled = false;
        setSlotState({ kind: 'loading' });
        apiJson<{ data: Slot[]; bookable_date: boolean }>(
            ServiceSlotController.slots.url(serviceId, { query: { date } }),
        )
            .then((res) => {
                if (!cancelled) {
                    setSlotState({
                        kind: 'ready',
                        slots: res.data,
                        bookableDate: res.bookable_date,
                    });
                }
            })
            .catch((e: unknown) => {
                if (!cancelled) {
                    setSlotState({
                        kind: 'error',
                        message:
                            e instanceof ApiError
                                ? e.message
                                : 'Could not load available times.',
                    });
                }
            });

        return () => {
            cancelled = true;
        };
    }, [serviceId, date, reloadKey]);

    return (
        <>
            <Head title="Book a service" />
            <div className="mx-auto w-full max-w-xl p-4">
                <Heading
                    title="Book a service"
                    description="Choose a service and a time. Your appointment is assigned to an authorized barangay staff member."
                />

                {services.length === 0 ? (
                    <EmptyState title="No services can be booked right now" />
                ) : (
                    <Form
                        {...BookingController.store.form()}
                        headers={headers}
                        onSuccess={rotate}
                        onError={() => setReloadKey((k) => k + 1)}
                        disableWhileProcessing
                        className="grid gap-5"
                    >
                        {({ processing, errors }) => (
                            <>
                                <div className="grid gap-2">
                                    <Label htmlFor="service_id">Service</Label>
                                    <select
                                        id="service_id"
                                        name="service_id"
                                        required
                                        value={serviceId}
                                        onChange={(e) =>
                                            setServiceId(e.target.value)
                                        }
                                        aria-describedby="service-details"
                                        className="h-11 rounded-md border bg-background px-3 text-base"
                                    >
                                        <option value="" disabled>
                                            Choose a service
                                        </option>
                                        {services.map((s) => (
                                            <option key={s.id} value={s.id}>
                                                {s.name}
                                            </option>
                                        ))}
                                    </select>
                                    <InputError message={errors.service_id} />
                                    <div
                                        id="service-details"
                                        aria-live="polite"
                                        className="grid gap-1 text-sm text-muted-foreground"
                                    >
                                        {selected && (
                                            <>
                                                <p>{selected.description}</p>
                                                <p>
                                                    Requirements:{' '}
                                                    {selected.requirements_text}
                                                </p>
                                                <p>
                                                    About{' '}
                                                    {selected.duration_minutes}{' '}
                                                    minutes
                                                    {selected.fee_text &&
                                                        ` · Fee: ${selected.fee_text} (pay at the barangay hall)`}
                                                </p>
                                            </>
                                        )}
                                    </div>
                                </div>

                                <div className="grid gap-2">
                                    <Label htmlFor="date">Date</Label>
                                    <Input
                                        id="date"
                                        type="date"
                                        min={minDate}
                                        max={maxDate}
                                        value={date}
                                        onChange={(e) =>
                                            setDate(e.target.value)
                                        }
                                        required
                                        className="h-11"
                                    />
                                </div>

                                <fieldset className="grid gap-2">
                                    <legend className="mb-1 text-sm font-medium">
                                        Available times
                                    </legend>
                                    <div aria-live="polite">
                                        {slotState.kind === 'idle' && (
                                            <p className="text-sm text-muted-foreground">
                                                Choose a service and a date to
                                                see available times.
                                            </p>
                                        )}
                                        {slotState.kind === 'loading' && (
                                            <p className="flex items-center gap-2 text-sm">
                                                <Spinner /> Loading times…
                                            </p>
                                        )}
                                        {slotState.kind === 'error' && (
                                            <p className="text-sm text-destructive">
                                                {slotState.message}
                                            </p>
                                        )}
                                        {slotState.kind === 'ready' &&
                                            slotState.slots.length === 0 && (
                                                <p className="text-sm">
                                                    {slotState.bookableDate
                                                        ? 'No free times on this date. Please try another date.'
                                                        : 'The barangay hall is not taking appointments on this date. Please choose another date.'}
                                                </p>
                                            )}
                                        {slotState.kind === 'ready' &&
                                            slotState.slots.length > 0 && (
                                                <div className="grid grid-cols-3 gap-2 sm:grid-cols-4">
                                                    {slotState.slots.map(
                                                        (slot) => (
                                                            <label
                                                                key={
                                                                    slot.starts_at
                                                                }
                                                                className="flex min-h-11 cursor-pointer items-center justify-center rounded-lg border px-2 text-sm has-checked:border-primary has-checked:bg-primary has-checked:text-primary-foreground has-focus-visible:ring-2 has-focus-visible:ring-ring"
                                                            >
                                                                <input
                                                                    type="radio"
                                                                    name="starts_at"
                                                                    value={
                                                                        slot.starts_at
                                                                    }
                                                                    required
                                                                    className="sr-only"
                                                                />
                                                                {slot.label}
                                                            </label>
                                                        ),
                                                    )}
                                                </div>
                                            )}
                                    </div>
                                    <InputError message={errors.starts_at} />
                                </fieldset>

                                <div className="grid gap-2">
                                    <Label htmlFor="purpose">Purpose</Label>
                                    <textarea
                                        id="purpose"
                                        name="purpose"
                                        required
                                        minLength={5}
                                        maxLength={500}
                                        rows={3}
                                        className="rounded-md border bg-background px-3 py-2 text-base"
                                    />
                                    <InputError message={errors.purpose} />
                                </div>

                                <InputError message={errors.idempotency_key} />
                                <Button type="submit" className="h-11">
                                    {processing && <Spinner />}
                                    Confirm booking
                                </Button>
                            </>
                        )}
                    </Form>
                )}
            </div>
        </>
    );
}
