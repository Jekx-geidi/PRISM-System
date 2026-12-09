import { Link, usePage } from '@inertiajs/react';
import { Bell } from 'lucide-react';
import type { ReactNode } from 'react';
import BottomNav from '@/components/bottom-nav';
import BrandMark from '@/components/brand-mark';
import OfflineBanner from '@/components/offline-banner';
import { bottomNavFor } from '@/lib/navigation';

/**
 * Mobile-first app shell: branded top bar, content, bottom navigation (UIS).
 */
export default function AppLayout({ children }: { children: ReactNode }) {
    const page = usePage();
    const { auth } = page.props;
    const path = new URL(page.url, 'http://localhost').pathname;
    const unread = auth.unreadNotifications;

    return (
        <div className="min-h-svh bg-slate-50 dark:bg-background">
            <a
                href="#main"
                className="sr-only focus:not-sr-only focus:absolute focus:top-2 focus:left-2 focus:z-50 focus:rounded focus:bg-background focus:px-3 focus:py-2"
            >
                Skip to content
            </a>
            <OfflineBanner />
            <header className="sticky top-0 z-30 bg-brand-ink text-white shadow-sm">
                <div className="mx-auto flex h-14 max-w-3xl items-center justify-between px-4">
                    <Link
                        href="/home"
                        className="flex items-center gap-2 rounded-lg focus-visible:ring-2 focus-visible:ring-brand-lime focus-visible:outline-none"
                    >
                        <BrandMark size={32} />
                        <span className="text-lg font-extrabold tracking-tight">
                            PRISM
                        </span>
                    </Link>
                    <Link
                        href="/notifications"
                        className="relative inline-flex size-11 items-center justify-center rounded-full hover:bg-white/10 focus-visible:ring-2 focus-visible:ring-brand-lime focus-visible:outline-none"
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
            </header>
            <main id="main" tabIndex={-1} className="pb-24 outline-none">
                {children}
            </main>
            <BottomNav items={bottomNavFor(auth)} currentPath={path} />
        </div>
    );
}
