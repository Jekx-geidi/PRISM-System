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
            className="fixed inset-x-0 bottom-0 z-40 border-t bg-background/95 pb-[env(safe-area-inset-bottom)] backdrop-blur md:hidden"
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
                                    'flex min-h-14 tap flex-col items-center justify-center gap-0.5 text-xs font-medium',
                                    current
                                        ? 'text-brand-green dark:text-brand-lime'
                                        : 'text-muted-foreground',
                                )}
                            >
                                <span
                                    className={cn(
                                        'grid h-7 w-12 place-items-center rounded-full transition-colors',
                                        current && 'bg-accent',
                                    )}
                                >
                                    <Icon
                                        aria-hidden="true"
                                        className="size-5"
                                    />
                                </span>
                                <span
                                    className={cn(current && 'font-semibold')}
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
