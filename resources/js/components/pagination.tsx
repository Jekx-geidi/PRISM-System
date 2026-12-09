import { Link } from '@inertiajs/react';
import type { Paginated } from '@/types/pagination';

/**
 * Previous / next pagination with a page summary. Large touch targets for mobile.
 */
export default function Pagination<T>({ page }: { page: Paginated<T> }) {
    if (page.last_page <= 1) {
        return null;
    }

    const prev = page.links[0]?.url ?? null;
    const next = page.links[page.links.length - 1]?.url ?? null;
    const linkClass =
        'inline-flex min-h-11 min-w-24 items-center justify-center rounded-lg border px-4 text-sm font-medium';

    return (
        <nav
            aria-label="Pagination"
            className="mt-4 flex items-center justify-between gap-2"
        >
            {prev ? (
                <Link href={prev} className={linkClass} preserveScroll>
                    Previous
                </Link>
            ) : (
                <span aria-hidden="true" />
            )}
            <span className="text-sm text-muted-foreground">
                Page {page.current_page} of {page.last_page}
            </span>
            {next ? (
                <Link href={next} className={linkClass} preserveScroll>
                    Next
                </Link>
            ) : (
                <span aria-hidden="true" />
            )}
        </nav>
    );
}
