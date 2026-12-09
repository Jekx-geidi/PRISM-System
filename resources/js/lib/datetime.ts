/** PRD: timestamps stored UTC, displayed in Asia/Manila. */
export const DISPLAY_TIME_ZONE = 'Asia/Manila';

export function formatDateTime(iso: string | null | undefined): string {
    if (!iso) {
        return '—';
    }

    return new Intl.DateTimeFormat('en-PH', {
        timeZone: DISPLAY_TIME_ZONE,
        dateStyle: 'medium',
        timeStyle: 'short',
    }).format(new Date(iso));
}

export function formatDate(iso: string | null | undefined): string {
    if (!iso) {
        return '—';
    }

    return new Intl.DateTimeFormat('en-PH', {
        timeZone: DISPLAY_TIME_ZONE,
        dateStyle: 'medium',
    }).format(new Date(iso));
}
