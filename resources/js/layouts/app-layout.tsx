import { Link, usePage } from '@inertiajs/react';
import { Bell } from 'lucide-react';
import type { ReactNode } from 'react';
import BottomNav from '@/components/bottom-nav';
import BrandMark from '@/components/brand-mark';
import OfflineBanner from '@/components/offline-banner';
import { bottomNavFor, isCurrent } from '@/lib/navigation';
import { cn } from '@/lib/utils';

/**
 * App shell (UIS). Phone: branded top bar plus bottom navigation. Desktop browser: the same
 * items as a top menu. Installed PWA: safe-area padding and a short page-enter animation.
 */
export default function AppLayout({ children }: { children: ReactNode }) {
    const page = usePage();
    const { auth } = page.props;
    const path = new URL(page.url, 'http://localhost').pathname;
    const unread = auth.unreadNotifications;
    const items = bottomNavFor(auth);

    return (
        <div className="min-h-svh bg-slate-50 dark:bg-background">
            <a
                href="#main"
                className="sr-only focus:not-sr-only focus:absolute focus:top-2 focus:left-2 focus:z-50 focus:rounded focus:bg-background focus:px-3 focus:py-2"
            >
                Skip to content
            </a>
            <OfflineBanner />
            <header className="sticky top-0 z-30 bg-brand-ink text-white shadow-sm standalone:pt-[env(safe-area-inset-top)]">
                <div className="mx-auto flex h-14 max-w-5xl items-center gap-6 px-4 md:h-16">
                    <Link
                        href="/home"
                        className="flex tap items-center gap-2 rounded-lg focus-visible:ring-2 focus-visible:ring-brand-lime focus-visible:outline-none"
                    >
                        <BrandMark size={32} />
                        <span className="text-lg font-extrabold tracking-tight">
                            PRISM
                        </span>
                    </Link>

                    <nav aria-label="Main" className="hidden flex-1 md:block">
                        <ul className="flex gap-1">
                            {items.map((item) => {
                                const current = isCurrent(item, path);

                                return (
                                    <li key={item.href}>
                                        <Link
                                            href={item.href}
                                            aria-current={
                                                current ? 'page' : undefined
                                            }
                                            className={cn(
                                                'inline-flex h-10 items-center rounded-full px-4 text-sm font-medium hover:bg-white/10 focus-visible:ring-2 focus-visible:ring-brand-lime focus-visible:outline-none',
                                                current
                                                    ? 'bg-white/15 text-brand-lime'
                                                    : 'text-white/80',
                                            )}
                                        >
                                            {item.label}
                                        </Link>
                                    </li>
                                );
                            })}
                        </ul>
                    </nav>

                    <div className="ml-auto flex items-center gap-3">
                        <span className="hidden max-w-48 truncate text-sm text-white/70 lg:inline">
                            {auth.user.name}
                        </span>
                        <Link
                            href="/notifications"
                            className="relative inline-flex size-11 tap items-center justify-center rounded-full hover:bg-white/10 focus-visible:ring-2 focus-visible:ring-brand-lime focus-visible:outline-none"
                            aria-label={
                                unread > 0
                                    ? `Notifications, ${unread} unread`
                                    : 'Notifications'
                            }
                        >
                            <Bell aria-hidden="true" className="size-5" />
                            {unread > 0 && (
                                <span
                                    aria-hidden="true"
                                    className="absolute top-1 right-1 min-w-5 rounded-full bg-brand-red px-1 text-center text-xs font-semibold text-white ring-2 ring-brand-ink"
                                >
                                    {unread}
                                </span>
                            )}
                        </Link>
                    </div>
                </div>
            </header>
            <main
                id="main"
                tabIndex={-1}
                className="pb-24 outline-none md:pb-10 standalone:pb-[calc(6rem+env(safe-area-inset-bottom))]"
            >
                <div
                    key={path}
                    className="standalone:motion-safe:animate-page-in"
                >
                    {children}
                </div>
            </main>
            <BottomNav items={items} currentPath={path} />
        </div>
    );
}
