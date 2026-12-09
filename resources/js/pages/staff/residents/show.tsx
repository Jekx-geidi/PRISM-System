import { Form, Head } from '@inertiajs/react';
import ResidencyDecisionController from '@/actions/App/Http/Controllers/Staff/ResidencyDecisionController';
import ResidentController from '@/actions/App/Http/Controllers/Staff/ResidentController';
import Heading from '@/components/heading';
import InputError from '@/components/input-error';
import StatusBadge, { statusLabel } from '@/components/status-badge';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { formatDate } from '@/lib/datetime';

type Props = {
    resident: {
        id: string;
        reference: string;
        given_name: string;
        family_name: string;
        birth_date: string | null;
        residency_status: string;
        verified_at: string | null;
        has_account: boolean;
        household: { reference: string; purok: string; address: string } | null;
        created_at: string | null;
    };
    rejectionReasons: string[];
};

export default function ResidentShow({ resident, rejectionReasons }: Props) {
    const pending = resident.residency_status === 'pending';

    return (
        <>
            <Head title={`Resident ${resident.reference}`} />
            <div className="mx-auto grid w-full max-w-xl gap-6 p-4">
                <div className="flex items-start justify-between gap-4">
                    <Heading
                        title={`${resident.given_name} ${resident.family_name}`}
                        description={resident.reference}
                    />
                    <StatusBadge status={resident.residency_status} />
                </div>

                <dl className="grid grid-cols-[auto_1fr] gap-x-4 gap-y-2 rounded-xl border p-4 text-sm">
                    <dt className="text-muted-foreground">Birth date</dt>
                    <dd>{resident.birth_date ?? '—'}</dd>
                    <dt className="text-muted-foreground">Household</dt>
                    <dd>
                        {resident.household
                            ? `${resident.household.reference} · ${resident.household.purok}, ${resident.household.address}`
                            : '—'}
                    </dd>
                    <dt className="text-muted-foreground">Login account</dt>
                    <dd>{resident.has_account ? 'Linked' : 'None'}</dd>
                    <dt className="text-muted-foreground">Verified</dt>
                    <dd>{formatDate(resident.verified_at)}</dd>
                </dl>

                {pending && (
                    <section
                        aria-labelledby="decision-heading"
                        className="grid gap-4 rounded-xl border p-4"
                    >
                        <h2 id="decision-heading" className="font-semibold">
                            Residency decision
                        </h2>
                        <Form
                            {...ResidencyDecisionController.verify.form(
                                resident.id,
                            )}
                            disableWhileProcessing
                        >
                            <Button type="submit" className="h-11 w-full">
                                Verify residency
                            </Button>
                        </Form>

                        <Form
                            {...ResidencyDecisionController.reject.form(
                                resident.id,
                            )}
                            disableWhileProcessing
                            className="grid gap-2"
                        >
                            {({ errors }) => (
                                <>
                                    <Label htmlFor="reason_code">
                                        Rejection reason
                                    </Label>
                                    <select
                                        id="reason_code"
                                        name="reason_code"
                                        required
                                        defaultValue=""
                                        className="h-11 rounded-md border bg-background px-3 text-base"
                                    >
                                        <option value="" disabled>
                                            Choose a reason
                                        </option>
                                        {rejectionReasons.map((r) => (
                                            <option key={r} value={r}>
                                                {statusLabel(r)}
                                            </option>
                                        ))}
                                    </select>
                                    <InputError message={errors.reason_code} />
                                    <Button
                                        type="submit"
                                        variant="destructive"
                                        className="h-11"
                                    >
                                        Reject registration
                                    </Button>
                                </>
                            )}
                        </Form>

                        {resident.has_account && (
                            <Form
                                {...ResidencyDecisionController.link.form(
                                    resident.id,
                                )}
                                disableWhileProcessing
                                className="grid gap-2"
                            >
                                {({ errors }) => (
                                    <>
                                        <Label htmlFor="target_reference">
                                            Link account to existing record
                                        </Label>
                                        <Input
                                            id="target_reference"
                                            name="target_reference"
                                            placeholder="RES-XXXXXXXX"
                                            autoComplete="off"
                                            required
                                        />
                                        <InputError
                                            message={errors.target_reference}
                                        />
                                        <Button
                                            type="submit"
                                            variant="outline"
                                            className="h-11"
                                        >
                                            Link and verify
                                        </Button>
                                    </>
                                )}
                            </Form>
                        )}
                    </section>
                )}

                <section
                    aria-labelledby="edit-heading"
                    className="grid gap-4 rounded-xl border p-4"
                >
                    <h2 id="edit-heading" className="font-semibold">
                        Edit details
                    </h2>
                    <Form
                        {...ResidentController.update.form(resident.id)}
                        disableWhileProcessing
                        className="grid gap-4"
                    >
                        {({ errors }) => (
                            <>
                                <div className="grid gap-2">
                                    <Label htmlFor="given_name">
                                        Given name
                                    </Label>
                                    <Input
                                        id="given_name"
                                        name="given_name"
                                        defaultValue={resident.given_name}
                                        required
                                    />
                                    <InputError message={errors.given_name} />
                                </div>
                                <div className="grid gap-2">
                                    <Label htmlFor="family_name">
                                        Family name
                                    </Label>
                                    <Input
                                        id="family_name"
                                        name="family_name"
                                        defaultValue={resident.family_name}
                                        required
                                    />
                                    <InputError message={errors.family_name} />
                                </div>
                                <div className="grid gap-2">
                                    <Label htmlFor="birth_date">
                                        Birth date
                                    </Label>
                                    <Input
                                        id="birth_date"
                                        name="birth_date"
                                        type="date"
                                        defaultValue={resident.birth_date ?? ''}
                                    />
                                    <InputError message={errors.birth_date} />
                                </div>
                                <div className="grid gap-2">
                                    <Label htmlFor="household_reference">
                                        Household reference
                                    </Label>
                                    <Input
                                        id="household_reference"
                                        name="household_reference"
                                        defaultValue={
                                            resident.household?.reference ?? ''
                                        }
                                        autoComplete="off"
                                    />
                                    <InputError
                                        message={errors.household_reference}
                                    />
                                </div>
                                <Button type="submit" className="h-11">
                                    Save changes
                                </Button>
                            </>
                        )}
                    </Form>
                </section>
            </div>
        </>
    );
}
