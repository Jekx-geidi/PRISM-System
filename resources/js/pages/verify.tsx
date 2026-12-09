import { Head } from '@inertiajs/react';
import { CircleCheck, CircleHelp, CircleX } from 'lucide-react';
import { formatDate } from '@/lib/datetime';

type Result =
    | { status: 'not_found' }
    | {
          status: 'valid' | 'revoked';
          serial: string;
          type: string;
          issued_at: string;
          revoked_at: string | null;
      };

const COPY = {
    valid: {
        title: 'Valid certificate',
        icon: CircleCheck,
        tone: 'border-emerald-300 bg-emerald-50 text-emerald-950',
    },
    revoked: {
        title: 'Revoked — not valid',
        icon: CircleX,
        tone: 'border-red-300 bg-red-50 text-red-950',
    },
    not_found: {
        title: 'Not found',
        icon: CircleHelp,
        tone: 'border-slate-300 bg-slate-50 text-slate-950',
    },
} as const;

/**
 * UIS /verify/{token}: public result with minimal metadata only.
 */
export default function Verify({ result }: { result: Result }) {
    const copy = COPY[result.status];
    const Icon = copy.icon;

    return (
        <>
            <Head title="Verify a certificate" />
            <main
                id="main"
                className="mx-auto grid min-h-svh w-full max-w-md content-center gap-6 p-4"
            >
                <h1 className="text-xl font-semibold">
                    Project PRISM certificate check
                </h1>
                <section
                    aria-live="polite"
                    className={`grid gap-3 rounded-xl border p-4 ${copy.tone}`}
                >
                    <p className="flex items-center gap-2 text-lg font-semibold">
                        <Icon aria-hidden="true" className="size-6" />
                        {copy.title}
                    </p>
                    {result.status === 'not_found' ? (
                        <p>
                            No certificate matches this link. Check that the
                            full address was copied.
                        </p>
                    ) : (
                        <dl className="grid grid-cols-[auto_1fr] gap-x-4 gap-y-1 text-sm">
                            <dt>Certificate</dt>
                            <dd>{result.type}</dd>
                            <dt>Serial</dt>
                            <dd>{result.serial}</dd>
                            <dt>Issued</dt>
                            <dd>{formatDate(result.issued_at)}</dd>
                            {result.revoked_at && (
                                <>
                                    <dt>Revoked</dt>
                                    <dd>{formatDate(result.revoked_at)}</dd>
                                </>
                            )}
                        </dl>
                    )}
                </section>
                <p className="text-sm text-muted-foreground">
                    Pilot system using synthetic data. Compare the serial with
                    the printed document.
                </p>
            </main>
        </>
    );
}
