import { Link } from '@inertiajs/react';
import { isCurrent, type BottomNavItem } from '@/lib/navigation';
import { cn } from '@/lib/utils';

export default function BottomNav({
    items,
    currentPath,
}: {
    items: BottomNavItem[];
    currentPath: string;
}) {
    return (
        <nav
            aria-label="Main"
            className="fixed inset-x-0 bottom-0 z-40 border-t bg-background pb-[env(safe-area-inset-bottom)]"
        >
            <ul className="mx-auto flex max-w-3xl">
                {items.map((item) => {
                    const current = isCurrent(item, currentPath);
                    const Icon = item.icon;

                    return (
                        <li key={item.href} className="flex-1">
                            <Link
                                href={item.href}
                                aria-current={current ? 'page' : undefined}
                                className={cn(
                                    'flex min-h-14 flex-col items-center justify-center gap-0.5 text-xs font-medium',
                                    current
                                        ? 'text-sky-800 dark:text-sky-300'
                                        : 'text-muted-foreground',
                                )}
                            >
                                <Icon aria-hidden="true" className="size-5" />
                                <span
                                    className={cn(
                                        current &&
                                            'underline decoration-2 underline-offset-4',
                                    )}
                                >
                                    {item.label}
                                </span>
                            </Link>
                        </li>
                    );
                })}
            </ul>
        </nav>
    );
}
