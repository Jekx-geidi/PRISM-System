import { Form, Head } from '@inertiajs/react';
import CertificateReviewController from '@/actions/App/Http/Controllers/Staff/CertificateReviewController';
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

type Props = CertificateDetailProps & {
    requester: { reference: string; name: string; residency_status: string };
    actions: string[];
};

type ActionCopy = {
    label: string;
    reasonLabel?: string;
    destructive?: boolean;
    confirm?: string;
};

const ACTIONS: Record<string, ActionCopy> = {
    start_review: { label: 'Forward for approval' },
    return: {
        label: 'Return to resident',
        reasonLabel: 'What the resident needs to correct',
    },
    approve: { label: 'Approve' },
    reject: {
        label: 'Reject',
        reasonLabel: 'Reason shown to the resident',
        destructive: true,
        confirm: 'Reject this request? The resident will see your reason.',
    },
    issue: {
        label: 'Issue certificate (generate PDF)',
        confirm: 'Issue this certificate now?',
    },
    revoke: {
        label: 'Revoke certificate',
        reasonLabel: 'Reason for revocation',
        destructive: true,
        confirm:
            'Revoke this certificate? Verification will show it as not valid.',
    },
};

function ActionForm({
    requestId,
    version,
    action,
}: {
    requestId: string;
    version: number;
    action: string;
}) {
    const copy = ACTIONS[action] ?? { label: action };
    const { headers, rotate } = useIdempotencyKey();
    const reasonId = `reason-${action}`;

    return (
        <Form
            {...CertificateReviewController.transition.form(requestId)}
            headers={headers}
            onSuccess={rotate}
            onBefore={() =>
                copy.confirm ? window.confirm(copy.confirm) : true
            }
            disableWhileProcessing
            className="grid gap-2"
        >
            {({ processing, errors }) => (
                <>
                    <input type="hidden" name="action" value={action} />
                    <input type="hidden" name="version" value={version} />
                    {copy.reasonLabel && (
                        <>
                            <Label htmlFor={reasonId}>{copy.reasonLabel}</Label>
                            <textarea
                                id={reasonId}
                                name="reason"
                                required
                                minLength={5}
                                maxLength={500}
                                rows={2}
                                className="rounded-md border bg-background px-3 py-2 text-base"
                            />
                            <InputError message={errors.reason} />
                        </>
                    )}
                    <Button
                        type="submit"
                        variant={copy.destructive ? 'destructive' : 'default'}
                        className="h-11"
                    >
                        {processing && <Spinner />}
                        {copy.label}
                    </Button>
                </>
            )}
        </Form>
    );
}

export default function StaffCertificateShow({
    request,
    timeline,
    requester,
    actions,
}: Props) {
    return (
        <>
            <Head title={`Request ${request.reference}`} />
            <div className="mx-auto grid w-full max-w-xl gap-6 p-4">
                <div className="flex items-start justify-between gap-4">
                    <Heading
                        title={request.type}
                        description={request.reference}
                    />
                    <StatusBadge status={request.status} />
                </div>

                <dl className="grid grid-cols-[auto_1fr] gap-x-4 gap-y-2 rounded-xl border p-4 text-sm">
                    <dt className="text-muted-foreground">Requester</dt>
                    <dd>
                        {requester.name} · {requester.reference}
                    </dd>
                    <dt className="text-muted-foreground">Residency</dt>
                    <dd>
                        <StatusBadge status={requester.residency_status} />
                    </dd>
                    <dt className="text-muted-foreground">Purpose</dt>
                    <dd className="break-words">{request.purpose}</dd>
                    <dt className="text-muted-foreground">Requested</dt>
                    <dd>{formatDate(request.created_at)}</dd>
                    <dt className="text-muted-foreground">Requirements</dt>
                    <dd>{request.requirements}</dd>
                    {request.reason && (
                        <>
                            <dt className="text-muted-foreground">Reason</dt>
                            <dd className="break-words">{request.reason}</dd>
                        </>
                    )}
                </dl>

                {actions.length > 0 && (
                    <section
                        aria-labelledby="actions-heading"
                        className="grid gap-4 rounded-xl border p-4"
                    >
                        <h2 id="actions-heading" className="font-semibold">
                            Next step
                        </h2>
                        {actions.map((action) => (
                            <ActionForm
                                key={action}
                                requestId={request.id}
                                version={request.version}
                                action={action}
                            />
                        ))}
                    </section>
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
