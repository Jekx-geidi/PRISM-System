import { Form, Head } from '@inertiajs/react';
import ServiceController from '@/actions/App/Http/Controllers/Admin/ServiceController';
import AdminTabs from '@/components/admin-tabs';
import EmptyState from '@/components/empty-state';
import Heading from '@/components/heading';
import InputError from '@/components/input-error';
import { statusLabel } from '@/components/status-badge';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';

type ServiceRow = {
    id: string;
    code: string;
    name: string;
    description: string;
    requirements_text: string;
    fee_text: string | null;
    duration_minutes: number;
    active: boolean;
    sort_order: number;
    staff_ids: string[];
};

type StaffRow = { id: string; name: string; roles: string[] };

type Props = {
    services: ServiceRow[];
    staff: StaffRow[];
    durations: number[];
};

const textareaClass =
    'min-h-24 w-full rounded-md border border-input bg-transparent px-3 py-2 text-base shadow-xs outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 md:text-sm';

function ServiceFields({
    idPrefix,
    service,
    durations,
    errors,
}: {
    idPrefix: string;
    service?: ServiceRow;
    durations: number[];
    errors: Record<string, string | undefined>;
}) {
    return (
        <>
            <div className="grid gap-4 sm:grid-cols-[10rem_1fr]">
                <div className="grid gap-2">
                    <Label htmlFor={`${idPrefix}-code`}>Code</Label>
                    <Input
                        id={`${idPrefix}-code`}
                        name="code"
                        placeholder="SVC-010"
                        defaultValue={service?.code}
                        required
                    />
                    <InputError message={errors.code} />
                </div>
                <div className="grid gap-2">
                    <Label htmlFor={`${idPrefix}-name`}>Name</Label>
                    <Input
                        id={`${idPrefix}-name`}
                        name="name"
                        defaultValue={service?.name}
                        required
                    />
                    <InputError message={errors.name} />
                </div>
            </div>
            <div className="grid gap-2">
                <Label htmlFor={`${idPrefix}-description`}>Description</Label>
                <textarea
                    id={`${idPrefix}-description`}
                    name="description"
                    defaultValue={service?.description}
                    required
                    className={textareaClass}
                />
                <InputError message={errors.description} />
            </div>
            <div className="grid gap-2">
                <Label htmlFor={`${idPrefix}-requirements`}>Requirements</Label>
                <textarea
                    id={`${idPrefix}-requirements`}
                    name="requirements_text"
                    defaultValue={service?.requirements_text}
                    required
                    className={textareaClass}
                />
                <InputError message={errors.requirements_text} />
            </div>
            <div className="grid gap-4 sm:grid-cols-3">
                <div className="grid gap-2">
                    <Label htmlFor={`${idPrefix}-fee`}>
                        Fee (display only)
                    </Label>
                    <Input
                        id={`${idPrefix}-fee`}
                        name="fee_text"
                        placeholder="e.g. ₱50"
                        defaultValue={service?.fee_text ?? ''}
                    />
                    <InputError message={errors.fee_text} />
                </div>
                <div className="grid gap-2">
                    <Label htmlFor={`${idPrefix}-duration`}>
                        Appointment length
                    </Label>
                    <select
                        id={`${idPrefix}-duration`}
                        name="duration_minutes"
                        defaultValue={service?.duration_minutes ?? 30}
                        className="h-11 rounded-md border border-input bg-transparent px-3 text-base md:text-sm"
                    >
                        {durations.map((d) => (
                            <option key={d} value={d}>
                                {d} minutes
                            </option>
                        ))}
                    </select>
                    <InputError message={errors.duration_minutes} />
                </div>
                <div className="grid gap-2">
                    <Label htmlFor={`${idPrefix}-order`}>Display order</Label>
                    <Input
                        id={`${idPrefix}-order`}
                        name="sort_order"
                        type="number"
                        min={0}
                        max={999}
                        defaultValue={service?.sort_order ?? 0}
                    />
                    <InputError message={errors.sort_order} />
                </div>
            </div>
            <label
                htmlFor={`${idPrefix}-active`}
                className="flex min-h-11 items-center gap-2 text-sm"
            >
                <input
                    id={`${idPrefix}-active`}
                    type="checkbox"
                    name="active"
                    value="1"
                    defaultChecked={service?.active ?? true}
                    className="size-5"
                />
                Active (shown to residents when staff are assigned)
            </label>
        </>
    );
}

export default function ServicesIndex({ services, staff, durations }: Props) {
    return (
        <>
            <Head title="Services" />
            <div className="mx-auto grid w-full max-w-3xl gap-6 p-4">
                <AdminTabs />
                <Heading
                    title="Services and staff assignments"
                    description="Choose which staff handle each document service. Assignment does not grant authority to approve or sign documents."
                />

                {services.length === 0 ? (
                    <EmptyState title="No services yet" />
                ) : (
                    <ul className="grid gap-3">
                        {services.map((s) => {
                            const bookable = s.active && s.staff_ids.length > 0;

                            return (
                                <li
                                    key={s.id}
                                    className="rounded-xl border p-4"
                                >
                                    <p className="text-sm text-muted-foreground">
                                        {s.code} · {s.duration_minutes} min
                                        {s.fee_text && ` · ${s.fee_text}`}
                                    </p>
                                    <p className="font-medium">{s.name}</p>
                                    <p className="mt-1 text-sm">
                                        {!s.active
                                            ? 'Inactive'
                                            : bookable
                                              ? `Bookable · ${s.staff_ids.length} staff assigned`
                                              : 'Not bookable: no staff assigned'}
                                    </p>

                                    <details className="mt-3">
                                        <summary className="min-h-11 cursor-pointer py-2 text-sm font-medium">
                                            Assign staff
                                        </summary>
                                        <Form
                                            {...ServiceController.updateStaff.form(
                                                s.id,
                                            )}
                                            disableWhileProcessing
                                            className="mt-2 grid gap-3"
                                        >
                                            {({ errors }) => (
                                                <>
                                                    <fieldset className="grid gap-1">
                                                        <legend className="mb-1 text-sm font-medium">
                                                            Staff who can handle{' '}
                                                            {s.name}
                                                        </legend>
                                                        {staff.length === 0 && (
                                                            <p className="text-sm text-muted-foreground">
                                                                No active staff
                                                                accounts.
                                                            </p>
                                                        )}
                                                        {staff.map((m) => (
                                                            <label
                                                                key={m.id}
                                                                htmlFor={`staff-${s.id}-${m.id}`}
                                                                className="flex min-h-11 items-center gap-2 text-sm"
                                                            >
                                                                <input
                                                                    id={`staff-${s.id}-${m.id}`}
                                                                    type="checkbox"
                                                                    name="staff_ids[]"
                                                                    value={m.id}
                                                                    defaultChecked={s.staff_ids.includes(
                                                                        m.id,
                                                                    )}
                                                                    className="size-5"
                                                                />
                                                                {m.name}
                                                                <span className="text-muted-foreground">
                                                                    (
                                                                    {m.roles
                                                                        .map(
                                                                            statusLabel,
                                                                        )
                                                                        .join(
                                                                            ', ',
                                                                        )}
                                                                    )
                                                                </span>
                                                            </label>
                                                        ))}
                                                    </fieldset>
                                                    <InputError
                                                        message={
                                                            errors.staff_ids ??
                                                            Object.entries(
                                                                errors,
                                                            ).find(([k]) =>
                                                                k.startsWith(
                                                                    'staff_ids.',
                                                                ),
                                                            )?.[1]
                                                        }
                                                    />
                                                    <Button
                                                        type="submit"
                                                        variant="outline"
                                                        className="h-11"
                                                    >
                                                        Save assignments
                                                    </Button>
                                                </>
                                            )}
                                        </Form>
                                    </details>

                                    <details className="mt-1">
                                        <summary className="min-h-11 cursor-pointer py-2 text-sm font-medium">
                                            Edit service
                                        </summary>
                                        <Form
                                            {...ServiceController.update.form(
                                                s.id,
                                            )}
                                            disableWhileProcessing
                                            className="mt-2 grid gap-4"
                                        >
                                            {({ errors }) => (
                                                <>
                                                    <ServiceFields
                                                        idPrefix={`edit-${s.id}`}
                                                        service={s}
                                                        durations={durations}
                                                        errors={errors}
                                                    />
                                                    <Button
                                                        type="submit"
                                                        variant="outline"
                                                        className="h-11"
                                                    >
                                                        Save service
                                                    </Button>
                                                </>
                                            )}
                                        </Form>
                                    </details>
                                </li>
                            );
                        })}
                    </ul>
                )}

                <section
                    aria-labelledby="add-service-heading"
                    className="rounded-xl border p-4"
                >
                    <h2 id="add-service-heading" className="mb-3 font-semibold">
                        Add service
                    </h2>
                    <Form
                        {...ServiceController.store.form()}
                        disableWhileProcessing
                        resetOnSuccess
                        className="grid gap-4"
                    >
                        {({ errors }) => (
                            <>
                                <ServiceFields
                                    idPrefix="new"
                                    durations={durations}
                                    errors={errors}
                                />
                                <Button type="submit" className="h-11">
                                    Add service
                                </Button>
                            </>
                        )}
                    </Form>
                </section>
            </div>
        </>
    );
}
