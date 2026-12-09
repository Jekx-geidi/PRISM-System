import { Link, usePage } from '@inertiajs/react';
import { Bell } from 'lucide-react';
import type { ReactNode } from 'react';
import BottomNav from '@/components/bottom-nav';
import OfflineBanner from '@/components/offline-banner';
import { bottomNavFor } from '@/lib/navigation';

/**
 * Mobile-first app shell: top bar, content, bottom navigation (UIS).
 */
export default function AppLayout({ children }: { children: ReactNode }) {
    const page = usePage();
    const { auth } = page.props;
    const path = new URL(page.url, 'http://localhost').pathname;

    return (
        <div className="min-h-svh bg-background">
            <a
                href="#main"
                className="sr-only focus:not-sr-only focus:absolute focus:top-2 focus:left-2 focus:z-50 focus:rounded focus:bg-background focus:px-3 focus:py-2"
            >
                Skip to content
            </a>
            <OfflineBanner />
            <header className="sticky top-0 z-30 border-b bg-background/95 backdrop-blur">
                <div className="mx-auto flex h-14 max-w-3xl items-center justify-between px-4">
                    <Link
                        href="/home"
                        className="text-lg font-bold tracking-tight"
                    >
                        PRISM
                    </Link>
                    <div className="flex min-w-0 items-center gap-2">
                        <span className="truncate text-sm text-muted-foreground">
                            {auth.user.name}
                        </span>
                        <Link
                            href="/notifications"
                            className="relative inline-flex size-11 shrink-0 items-center justify-center rounded-full hover:bg-accent focus-visible:ring-2 focus-visible:outline-none"
                            aria-label={
                                auth.unreadNotifications > 0
                                    ? `Notifications, ${auth.unreadNotifications} unread`
                                    : 'Notifications'
                            }
                        >
                            <Bell aria-hidden="true" className="size-5" />
                            {auth.unreadNotifications > 0 && (
                                <span
                                    aria-hidden="true"
                                    className="absolute top-1 right-1 min-w-5 rounded-full bg-red-700 px-1 text-center text-xs font-semibold text-white"
                                >
                                    {auth.unreadNotifications}
                                </span>
                            )}
                        </Link>
                    </div>
                </div>
            </header>
            <main id="main" tabIndex={-1} className="pb-24 outline-none">
                {children}
            </main>
            <BottomNav items={bottomNavFor(auth)} currentPath={path} />
        </div>
    );
}
