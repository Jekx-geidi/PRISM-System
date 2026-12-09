import { statusLabel } from '@/components/status-badge';
import { formatDateTime } from '@/lib/datetime';

export type TimelineEntry = { to_status: string | null; at: string };

/** Frontend.md RequestTimeline: status history, oldest first. */
export default function RequestTimeline({
    entries,
}: {
    entries: TimelineEntry[];
}) {
    if (entries.length === 0) {
        return null;
    }

    return (
        <ol className="grid gap-3 border-l-2 border-slate-200 pl-4">
            {entries.map((entry, index) => (
                <li key={`${entry.at}-${index}`} className="text-sm">
                    <p className="font-medium">
                        {entry.to_status ? statusLabel(entry.to_status) : '—'}
                    </p>
                    <p className="text-muted-foreground">
                        <time dateTime={entry.at}>
                            {formatDateTime(entry.at)}
                        </time>
                    </p>
                </li>
            ))}
        </ol>
    );
}
