import { useEffect, useState } from 'react';

function useOnline(): boolean {
    const [online, setOnline] = useState(() =>
        typeof navigator === 'undefined' ? true : navigator.onLine,
    );

    useEffect(() => {
        const update = () => setOnline(navigator.onLine);
        window.addEventListener('online', update);
        window.addEventListener('offline', update);

        return () => {
            window.removeEventListener('online', update);
            window.removeEventListener('offline', update);
        };
    }, []);

    return online;
}

/**
 * PRD R09 / UXS: offline shows a clear banner and blocks every form submission
 * (no offline writes, no background sync, nothing persisted locally).
 */
export default function OfflineBanner() {
    const online = useOnline();

    useEffect(() => {
        if (online) {
            return;
        }

        const block = (event: Event) => {
            event.preventDefault();
            event.stopImmediatePropagation();
        };
        document.addEventListener('submit', block, true);

        return () => document.removeEventListener('submit', block, true);
    }, [online]);

    if (online) {
        return null;
    }

    return (
        <div
            role="status"
            className="sticky top-0 z-50 bg-amber-100 px-4 py-3 text-center text-sm font-medium text-amber-950"
        >
            You are offline. Nothing can be submitted until you reconnect.
        </div>
    );
}
