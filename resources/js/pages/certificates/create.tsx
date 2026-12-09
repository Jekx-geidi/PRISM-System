import { Form, Head } from '@inertiajs/react';
import { useState } from 'react';
import CertificateRequestController from '@/actions/App/Http/Controllers/CertificateRequestController';
import EmptyState from '@/components/empty-state';
import Heading from '@/components/heading';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { useIdempotencyKey } from '@/hooks/use-idempotency-key';

type Props = {
    types: { id: string; name: string; requirements_text: string }[];
    selectedType: string | null;
};

export default function CertificatesCreate({ types, selectedType }: Props) {
    const [typeId, setTypeId] = useState(selectedType ?? '');
    const { headers, rotate } = useIdempotencyKey();
    const selected = types.find((t) => t.id === typeId);

    return (
        <>
            <Head title="Request a certificate" />
            <div className="mx-auto w-full max-w-xl p-4">
                <Heading
                    title="Request a certificate"
                    description="The secretary reviews your request and the captain approves it."
                />

                {types.length === 0 ? (
                    <EmptyState title="No certificates are available right now" />
                ) : (
                    <Form
                        {...CertificateRequestController.store.form()}
                        headers={headers}
                        onSuccess={rotate}
                        disableWhileProcessing
                        className="grid gap-5"
                    >
                        {({ processing, errors }) => (
                            <>
                                <div className="grid gap-2">
                                    <Label htmlFor="certificate_type_id">
                                        Certificate
                                    </Label>
                                    <select
                                        id="certificate_type_id"
                                        name="certificate_type_id"
                                        required
                                        value={typeId}
                                        onChange={(e) =>
                                            setTypeId(e.target.value)
                                        }
                                        aria-describedby="requirements"
                                        className="h-11 rounded-md border bg-background px-3 text-base"
                                    >
                                        <option value="" disabled>
                                            Choose a certificate
                                        </option>
                                        {types.map((t) => (
                                            <option key={t.id} value={t.id}>
                                                {t.name}
                                            </option>
                                        ))}
                                    </select>
                                    <InputError
                                        message={errors.certificate_type_id}
                                    />
                                    <p
                                        id="requirements"
                                        className="text-sm text-muted-foreground"
                                        aria-live="polite"
                                    >
                                        {selected
                                            ? `Requirements: ${selected.requirements_text}`
                                            : ''}
                                    </p>
                                </div>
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
                                    Submit request
                                </Button>
                            </>
                        )}
                    </Form>
                )}
            </div>
        </>
    );
}
