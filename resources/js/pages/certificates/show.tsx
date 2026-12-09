import { Form, Head } from '@inertiajs/react';
import CertificateRequestController from '@/actions/App/Http/Controllers/CertificateRequestController';
import CertificateDownload from '@/components/certificate-download';
import Heading from '@/components/heading';
import InputError from '@/components/input-error';
import RequestTimeline from '@/components/request-timeline';
import StatusBadge from '@/components/status-badge';
import { Button } from '@/components/ui/button';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { useIdempotencyKey } from '@/hooks/use-idempotency-key';
import { formatDate } from '@/lib/datetime';
import type { CertificateDetailProps } from '@/types/certificates';

export default function CertificateShow({
    request,
    timeline,
}: CertificateDetailProps) {
    const { headers, rotate } = useIdempotencyKey();

    return (
        <>
            <Head title={request.type} />
            <div className="mx-auto grid w-full max-w-xl gap-6 p-4">
                <div className="flex items-start justify-between gap-4">
                    <Heading
                        title={request.type}
                        description={request.reference}
                    />
                    <StatusBadge status={request.status} />
                </div>

                <dl className="grid grid-cols-[auto_1fr] gap-x-4 gap-y-2 rounded-xl border p-4 text-sm">
                    <dt className="text-muted-foreground">Purpose</dt>
                    <dd className="break-words">{request.purpose}</dd>
                    <dt className="text-muted-foreground">Requested</dt>
                    <dd>{formatDate(request.created_at)}</dd>
                    <dt className="text-muted-foreground">Requirements</dt>
                    <dd>{request.requirements}</dd>
                </dl>

                {request.status === 'needs_correction' && (
                    <section
                        aria-labelledby="correction-heading"
                        className="grid gap-4 rounded-xl border border-amber-300 bg-amber-50 p-4 text-amber-950"
                    >
                        <h2 id="correction-heading" className="font-semibold">
                            Correction needed
                        </h2>
                        {request.reason && <p>{request.reason}</p>}
                        <Form
                            {...CertificateRequestController.resubmit.form(
                                request.id,
                            )}
                            headers={headers}
                            onSuccess={rotate}
                            disableWhileProcessing
                            className="grid gap-3"
                        >
                            {({ processing, errors }) => (
                                <>
                                    <input
                                        type="hidden"
                                        name="version"
                                        value={request.version}
                                    />
                                    <Label htmlFor="purpose">
                                        Updated purpose
                                    </Label>
                                    <textarea
                                        id="purpose"
                                        name="purpose"
                                        required
                                        minLength={5}
                                        maxLength={500}
                                        rows={3}
                                        defaultValue={request.purpose}
                                        className="rounded-md border bg-background px-3 py-2 text-base text-foreground"
                                    />
                                    <InputError message={errors.purpose} />
                                    <Button type="submit" className="h-11">
                                        {processing && <Spinner />}
                                        Send back for review
                                    </Button>
                                </>
                            )}
                        </Form>
                    </section>
                )}

                {(request.status === 'rejected' ||
                    request.status === 'revoked') &&
                    request.reason && (
                        <p className="rounded-xl border border-red-300 bg-red-50 p-4 text-sm text-red-900">
                            {request.reason}
                        </p>
                    )}

                <CertificateDownload request={request} />

                <section
                    aria-labelledby="timeline-heading"
                    className="grid gap-3"
                >
                    <h2 id="timeline-heading" className="font-semibold">
                        Status history
                    </h2>
                    <RequestTimeline entries={timeline} />
                </section>
            </div>
        </>
    );
}
