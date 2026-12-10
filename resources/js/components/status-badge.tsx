import { cn } from '@/lib/utils';

type Tone = 'neutral' | 'info' | 'success' | 'warning' | 'danger';

const toneClasses: Record<Tone, string> = {
    neutral: 'bg-slate-100 text-slate-800 ring-slate-300',
    info: 'bg-sky-50 text-sky-900 ring-sky-300',
    success: 'bg-emerald-50 text-emerald-900 ring-emerald-300',
    warning: 'bg-amber-50 text-amber-900 ring-amber-300',
    danger: 'bg-red-50 text-red-900 ring-red-300',
};

/** Maps workflow states to a tone. Unknown states fall back to neutral. */
const statusTone: Record<string, Tone> = {
    pending: 'warning',
    verified: 'success',
    rejected: 'danger',
    submitted: 'info',
    needs_correction: 'warning',
    under_review: 'info',
    approved: 'success',
    issued: 'success',
    revoked: 'danger',
    assigned: 'info',
    in_progress: 'info',
    resolved: 'success',
    planned: 'neutral',
    active: 'info',
    completed: 'success',
    cancelled: 'neutral',
    confirmed: 'success',
    checked_in: 'info',
    in_service: 'info',
    no_show: 'danger',
    draft: 'neutral',
    published: 'success',
    archived: 'neutral',
};

export function statusLabel(status: string): string {
    const text = status.replace(/_/g, ' ');

    return text.charAt(0).toUpperCase() + text.slice(1);
}

/**
 * Status shown as text plus colour, never colour alone (UIS).
 */
export default function StatusBadge({
    status,
    className,
}: {
    status: string;
    className?: string;
}) {
    const tone = statusTone[status] ?? 'neutral';

    return (
        <span
            className={cn(
                'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset',
                toneClasses[tone],
                className,
            )}
        >
            {statusLabel(status)}
        </span>
    );
}
