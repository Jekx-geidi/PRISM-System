import { Head, Link } from '@inertiajs/react';
import Heading from '@/components/heading';

type Queue = { key: string; count: number };

const QUEUES: Record<string, { label: string; href: string }> = {
    pending_residents: {
        label: 'Residents awaiting verification',
        href: '/staff/residents?status=pending',
    },
    certificates_submitted: {
        label: 'Certificate requests to review',
        href: '/staff/certificates?status=submitted',
    },
    certificates_approved: {
        label: 'Approved certificates to issue',
        href: '/staff/certificates?status=approved',
    },
    certificates_under_review: {
        label: 'Certificate requests awaiting approval',
        href: '/staff/certificates?status=under_review',
    },
};

export default function Work({ queues }: { queues: Queue[] }) {
    return (
        <>
            <Head title="Work" />
            <div className="mx-auto grid w-full max-w-xl gap-4 p-4">
                <Heading title="Work" description="Queues for your role." />
                <ul className="grid gap-3">
                    {queues.map((q) => {
                        const copy = QUEUES[q.key];

                        if (!copy) {
                            return null;
                        }

                        return (
                            <li key={q.key}>
                                <Link
                                    href={copy.href}
                                    className="flex min-h-11 tap items-center justify-between gap-3 rounded-xl border p-4 hover:bg-accent focus-visible:ring-2 focus-visible:outline-none"
                                >
                                    <span>{copy.label}</span>
                                    <span className="rounded-full bg-slate-100 px-3 py-1 text-sm font-semibold text-slate-900">
                                        {q.count}
                                    </span>
                                </Link>
                            </li>
                        );
                    })}
                </ul>
            </div>
        </>
    );
}
