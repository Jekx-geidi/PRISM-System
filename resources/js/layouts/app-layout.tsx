import { Link, usePage } from '@inertiajs/react';
import { Bell, CircleDot, Moon, ShieldCheck, Sun } from 'lucide-react';
import type { ReactNode } from 'react';
import BottomNav from '@/components/bottom-nav';
import BrandMark from '@/components/brand-mark';
import OfflineBanner from '@/components/offline-banner';
import { useAppearance } from '@/hooks/use-appearance';
import ResidentLayout from '@/layouts/resident-layout';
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
    const { resolvedAppearance, updateAppearance } = useAppearance();
    const pageTitle =
        path === '/home'
            ? 'Overview'
            : (items.find((item) => isCurrent(item, path))?.label ?? 'PRISM');

    if (!auth.user.is_staff) {
        return <ResidentLayout>{children}</ResidentLayout>;
    }

    const navigation = (
        <ul className="grid gap-1">
            {items.map((item) => {
                const current = isCurrent(item, path);
                const Icon = item.icon;

                return (
                    <li key={item.href}>
                        <Link
                            href={item.href}
                            aria-current={current ? 'page' : undefined}
                            className={cn(
                                'flex min-h-11 items-center gap-3 rounded-lg px-3 text-sm font-medium transition-colors focus-visible:ring-2 focus-visible:ring-brand-lime focus-visible:outline-none',
                                current
                                    ? 'bg-brand-lime text-brand-ink'
                                    : 'text-white/65 hover:bg-white/8 hover:text-white',
                            )}
                        >
                            <Icon aria-hidden="true" className="size-4" />
                            {item.label}
                        </Link>
                    </li>
                );
            })}
        </ul>
    );

    return (
        <div className="min-h-svh bg-background text-foreground">
            <a
                href="#main"
                className="sr-only focus:not-sr-only focus:absolute focus:top-2 focus:left-2 focus:z-50 focus:rounded focus:bg-background focus:px-3 focus:py-2 lg:hidden"
            >
                Skip to content
            </a>
            <OfflineBanner />
            <header className="sticky top-0 z-30 border-b bg-background/95 text-foreground shadow-sm backdrop-blur lg:hidden standalone:pt-[env(safe-area-inset-top)]">
                <div className="mx-auto flex h-14 max-w-5xl items-center gap-6 px-4 md:h-16">
                    <Link
                        href="/home"
                        className="flex tap items-center gap-2 rounded-lg focus-visible:ring-2 focus-visible:ring-brand-green focus-visible:outline-none"
                    >
                        <BrandMark size={32} />
                        <span className="text-sm font-extrabold tracking-tight">
                            PRISM
                        </span>
                    </Link>

                    <div className="ml-auto flex items-center gap-1">
                        <button
                            type="button"
                            onClick={() =>
                                updateAppearance(
                                    resolvedAppearance === 'dark'
                                        ? 'light'
                                        : 'dark',
                                )
                            }
                            className="inline-flex size-11 items-center justify-center rounded-full hover:bg-accent focus-visible:ring-2 focus-visible:ring-brand-green focus-visible:outline-none"
                            aria-label={
                                resolvedAppearance === 'dark'
                                    ? 'Switch to light mode'
                                    : 'Switch to dark mode'
                            }
                        >
                            {resolvedAppearance === 'dark' ? (
                                <Sun aria-hidden="true" className="size-5" />
                            ) : (
                                <Moon aria-hidden="true" className="size-5" />
                            )}
                        </button>
                        <span className="hidden max-w-48 truncate text-sm text-white/70 lg:inline">
                            {auth.user.name}
                        </span>
                        <Link
                            href="/notifications"
                            className="relative inline-flex size-11 tap items-center justify-center rounded-full hover:bg-accent focus-visible:ring-2 focus-visible:ring-brand-green focus-visible:outline-none"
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
                                    className="absolute top-1 right-1 min-w-5 rounded-full bg-brand-lime px-1 text-center text-xs font-semibold text-brand-ink ring-2 ring-background"
                                >
                                    {unread}
                                </span>
                            )}
                        </Link>
                    </div>
                </div>
            </header>
            <div className="mx-auto hidden min-h-svh max-w-[1600px] grid-cols-[15rem_minmax(0,1fr)_18rem] border-x border-white/8 bg-background lg:grid">
                <a
                    href="#desktop-main"
                    className="sr-only focus:not-sr-only focus:absolute focus:top-2 focus:left-2 focus:z-50 focus:rounded focus:bg-background focus:px-3 focus:py-2"
                >
                    Skip to content
                </a>
                <aside className="border-r border-white/8 bg-[#0b1024] p-4">
                    <Link
                        href="/home"
                        className="mb-8 flex items-center gap-3 rounded-lg p-2 focus-visible:ring-2 focus-visible:ring-brand-lime focus-visible:outline-none"
                    >
                        <BrandMark size={34} />
                        <span className="grid">
                            <span className="text-sm font-extrabold tracking-[0.16em] text-white">
                                PRISM
                            </span>
                            <span className="text-[10px] tracking-wide text-white/65 uppercase">
                                Barangay Paknaan
                            </span>
                        </span>
                    </Link>
                    <p className="mb-2 px-3 text-[10px] font-bold tracking-[0.14em] text-white/65 uppercase">
                        Workspace
                    </p>
                    <nav aria-label="Main">{navigation}</nav>
                    <div className="mt-8 border-t border-white/8 pt-5">
                        <p className="px-3 text-[10px] font-bold tracking-[0.14em] text-white/65 uppercase">
                            Signed in as
                        </p>
                        <p className="mt-2 px-3 text-sm font-medium text-white">
                            {auth.user.name}
                        </p>
                        <p className="mt-1 px-3 text-xs text-white/65">
                            {auth.user.roles.join(', ')}
                        </p>
                    </div>
                </aside>

                <main
                    id="desktop-main"
                    tabIndex={-1}
                    className="min-w-0 outline-none"
                >
                    <header className="flex h-18 items-center justify-between border-b border-white/8 bg-brand-ink px-7">
                        <div>
                            <p className="text-xs text-muted-foreground">
                                Dashboard
                            </p>
                            <h1 className="text-base font-semibold text-white">
                                {pageTitle}
                            </h1>
                        </div>
                        <div className="flex items-center gap-2">
                            <button
                                type="button"
                                onClick={() =>
                                    updateAppearance(
                                        resolvedAppearance === 'dark'
                                            ? 'light'
                                            : 'dark',
                                    )
                                }
                                className="inline-flex size-10 items-center justify-center rounded-lg border border-white/10 text-white/65 hover:bg-white/8 hover:text-white focus-visible:ring-2 focus-visible:ring-brand-lime focus-visible:outline-none"
                                aria-label={
                                    resolvedAppearance === 'dark'
                                        ? 'Switch to light mode'
                                        : 'Switch to dark mode'
                                }
                            >
                                {resolvedAppearance === 'dark' ? (
                                    <Sun
                                        aria-hidden="true"
                                        className="size-4"
                                    />
                                ) : (
                                    <Moon
                                        aria-hidden="true"
                                        className="size-4"
                                    />
                                )}
                            </button>
                            <Link
                                href="/notifications"
                                className="relative inline-flex size-10 items-center justify-center rounded-lg border border-white/10 text-white/65 hover:bg-white/8 hover:text-white focus-visible:ring-2 focus-visible:ring-brand-lime focus-visible:outline-none"
                                aria-label={
                                    unread > 0
                                        ? `Notifications, ${unread} unread`
                                        : 'Notifications'
                                }
                            >
                                <Bell aria-hidden="true" className="size-4" />
                                {unread > 0 && (
                                    <span className="absolute -top-1 -right-1 grid min-w-5 place-items-center rounded-full bg-brand-lime px-1 text-[10px] font-bold text-brand-ink">
                                        {unread}
                                    </span>
                                )}
                            </Link>
                        </div>
                    </header>
                    <div key={path} className="motion-safe:animate-page-in">
                        {children}
                    </div>
                </main>

                <aside
                    aria-label="System summary"
                    className="border-l border-white/8 bg-[#0b1024] p-5"
                >
                    <div className="flex items-center justify-between">
                        <h2 className="text-sm font-semibold text-white">
                            Updates
                        </h2>
                        <Link
                            href="/notifications"
                            className="text-xs font-medium text-brand-lime hover:underline"
                        >
                            View all
                        </Link>
                    </div>
                    <Link
                        href="/notifications"
                        className="mt-4 grid gap-1 rounded-lg border border-white/8 bg-white/3 p-4 hover:border-brand-lime/35 focus-visible:ring-2 focus-visible:ring-brand-lime focus-visible:outline-none"
                    >
                        <span className="flex items-center gap-2 text-xs font-medium text-white/65">
                            <Bell
                                aria-hidden="true"
                                className="size-3.5 text-brand-lime"
                            />
                            Notifications
                        </span>
                        <span className="text-2xl font-bold text-white">
                            {unread}
                        </span>
                        <span className="text-xs text-white/70">
                            Unread updates
                        </span>
                    </Link>
                    <div className="mt-7 border-t border-white/8 pt-5">
                        <h2 className="text-sm font-semibold text-white">
                            Workspace status
                        </h2>
                        <ul className="mt-4 grid gap-4 text-sm">
                            <li className="flex gap-3">
                                <CircleDot
                                    aria-hidden="true"
                                    className="mt-0.5 size-4 shrink-0 text-brand-lime"
                                />
                                <span>
                                    <span className="block text-white/80">
                                        Private workspace
                                    </span>
                                    <span className="text-xs text-white/70">
                                        Your records stay scoped to your access.
                                    </span>
                                </span>
                            </li>
                            <li className="flex gap-3">
                                <ShieldCheck
                                    aria-hidden="true"
                                    className="mt-0.5 size-4 shrink-0 text-brand-lime"
                                />
                                <span>
                                    <span className="block text-white/80">
                                        Secure pilot
                                    </span>
                                    <span className="text-xs text-white/70">
                                        Synthetic data only.
                                    </span>
                                </span>
                            </li>
                        </ul>
                    </div>
                </aside>
            </div>
            <main
                id="main"
                tabIndex={-1}
                className="pb-24 outline-none lg:hidden standalone:pb-[calc(6rem+env(safe-area-inset-bottom))]"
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
