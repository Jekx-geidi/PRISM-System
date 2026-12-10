import { Head, Link, router } from '@inertiajs/react';
import { useEffect, useState } from 'react';
import EmptyState from '@/components/empty-state';
import Heading from '@/components/heading';
import { statusLabel } from '@/components/status-badge';
import { Spinner } from '@/components/ui/spinner';
import { apiJson, ApiError } from '@/lib/api';
import { formatDateTime } from '@/lib/datetime';

type Notification = {
    id: string;
    type: string;
    reference: string | null;
    url: string | null;
    read_at: string | null;
    created_at: string | null;
};

type State =
    | { kind: 'loading' }
    | { kind: 'error'; message: string }
    | { kind: 'ready'; items: Notification[] };

function describe(n: Notification): string {
    const [resource, status] = n.type.split('.');

    if (resource === 'certificate_request' && status) {
        return `Request ${n.reference ?? ''} is now: ${statusLabel(status)}`;
    }

    if (resource === 'appointment') {
        const ref = n.reference ?? '';

        switch (status) {
            case 'confirmed':
                return `Appointment ${ref} is confirmed`;
            case 'assigned':
                return `New appointment ${ref} assigned to you`;
            case 'cancelled':
                return `Appointment ${ref} was cancelled`;
            default:
                return `Appointment ${ref} updated`;
        }
    }

    return 'Update';
}

/**
 * Frontend.md NotificationList. Loaded from GET /api/notifications (network-only).
 */
export default function Notifications() {
    const [state, setState] = useState<State>({ kind: 'loading' });

    useEffect(() => {
        apiJson<{ data: Notification[] }>('/api/notifications')
            .then((res) => setState({ kind: 'ready', items: res.data }))
            .catch((e: unknown) =>
                setState({
                    kind: 'error',
                    message:
                        e instanceof ApiError
                            ? e.message
                            : 'Could not load notifications. Check your connection.',
                }),
            );
    }, []);

    async function open(n: Notification) {
        if (!n.read_at) {
            await apiJson(`/api/notifications/${n.id}/read`, {
                method: 'POST',
            }).catch(() => undefined);
        }

        router.visit(n.url ?? '/home');
    }

    return (
        <>
            <Head title="Notifications" />
            <div className="mx-auto grid w-full max-w-xl gap-4 p-4">
                <Heading title="Notifications" />

                {state.kind === 'loading' && (
                    <p
                        className="flex items-center gap-2 text-sm"
                        role="status"
                    >
                        <Spinner /> Loading…
                    </p>
                )}

                {state.kind === 'error' && (
                    <p
                        role="alert"
                        className="rounded-xl border border-red-300 bg-red-50 p-4 text-sm text-red-900"
                    >
                        {state.message}
                    </p>
                )}

                {state.kind === 'ready' && state.items.length === 0 && (
                    <EmptyState title="No notifications yet">
                        Updates on your requests appear here.
                    </EmptyState>
                )}

                {state.kind === 'ready' && state.items.length > 0 && (
                    <ul className="grid gap-3">
                        {state.items.map((n) => (
                            <li key={n.id}>
                                <button
                                    type="button"
                                    onClick={() => open(n)}
                                    className="flex min-h-11 w-full tap items-start justify-between gap-3 rounded-xl border p-4 text-left hover:bg-accent focus-visible:ring-2 focus-visible:outline-none"
                                >
                                    <span className="grid">
                                        <span
                                            className={
                                                n.read_at ? '' : 'font-semibold'
                                            }
                                        >
                                            {describe(n)}
                                        </span>
                                        <span className="text-sm text-muted-foreground">
                                            {formatDateTime(n.created_at)}
                                        </span>
                                    </span>
                                    {!n.read_at && (
                                        <span className="rounded-full bg-sky-100 px-2 py-0.5 text-xs font-medium text-sky-900">
                                            New
                                        </span>
                                    )}
                                </button>
                            </li>
                        ))}
                    </ul>
                )}

                <Link href="/home" className="text-sm underline">
                    Back to home
                </Link>
            </div>
        </>
    );
}
