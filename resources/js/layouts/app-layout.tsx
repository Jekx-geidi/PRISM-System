import { Link, usePage } from '@inertiajs/react';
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
                    <span className="max-w-[50%] truncate text-sm text-muted-foreground">
                        {auth.user.name}
                    </span>
                </div>
            </header>
            <main id="main" tabIndex={-1} className="pb-24 outline-none">
                {children}
            </main>
            <BottomNav items={bottomNavFor(auth)} currentPath={path} />
        </div>
    );
}
