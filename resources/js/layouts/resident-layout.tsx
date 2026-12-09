import { Link, usePage } from '@inertiajs/react';
import {
    Bell,
    Bot,
    CalendarDays,
    FileWarning,
    Home,
    Moon,
    Sun,
    UserRound,
    type LucideIcon,
} from 'lucide-react';
import type { ReactNode } from 'react';
import BrandMark from '@/components/brand-mark';
import OfflineBanner from '@/components/offline-banner';
import { useAppearance } from '@/hooks/use-appearance';
import { cn } from '@/lib/utils';

type ResidentNavItem = {
    label: string;
    icon: LucideIcon;
    href?: string;
    unavailable?: string;
};

const residentNav: ResidentNavItem[] = [
    { label: 'Home', icon: Home, href: '/home' },
    {
        label: 'Bookings',
        icon: CalendarDays,
        unavailable: 'Appointment booking is not available in this pilot yet.',
    },
    {
        label: 'Reports',
        icon: FileWarning,
        unavailable: 'Concern reporting is not available in this pilot yet.',
    },
    {
        label: 'AI Chat',
        icon: Bot,
        unavailable: 'PRISMS AI is not available in this pilot yet.',
    },
    { label: 'Account', icon: UserRound, href: '/profile' },
];

function ThemeToggle() {
    const { resolvedAppearance, updateAppearance } = useAppearance();
    const isDark = resolvedAppearance === 'dark';

    return (
        <button
            type="button"
            onClick={() => updateAppearance(isDark ? 'light' : 'dark')}
            className="inline-flex size-11 items-center justify-center rounded-full text-foreground hover:bg-accent focus-visible:ring-2 focus-visible:ring-brand-green focus-visible:outline-none"
            aria-label={isDark ? 'Switch to light mode' : 'Switch to dark mode'}
        >
            {isDark ? (
                <Sun aria-hidden="true" className="size-5" />
            ) : (
                <Moon aria-hidden="true" className="size-5" />
            )}
        </button>
    );
}

function Navigation({ mobile = false }: { mobile?: boolean }) {
    const path = new URL(usePage().url, 'http://localhost').pathname;

    return (
        <nav aria-label="Resident navigation">
            <ul
                className={
                    mobile ? 'grid grid-cols-5' : 'flex items-center gap-1'
                }
            >
                {residentNav.map(({ label, icon: Icon, href, unavailable }) => {
                    const current = href === path;
                    const base = mobile
                        ? 'flex min-h-14 flex-col items-center justify-center gap-1 text-[10px] font-semibold'
                        : 'inline-flex h-10 items-center gap-2 rounded-full px-3 text-sm font-semibold';

                    if (!href) {
                        return (
                            <li key={label} className={mobile ? '' : undefined}>
                                <span
                                    aria-disabled="true"
                                    title={unavailable}
                                    className={cn(
                                        base,
                                        'cursor-not-allowed text-muted-foreground/65',
                                    )}
                                >
                                    <Icon
                                        aria-hidden="true"
                                        className="size-4"
                                    />
                                    <span>{label}</span>
                                </span>
                            </li>
                        );
                    }

                    return (
                        <li key={label} className={mobile ? '' : undefined}>
                            <Link
                                href={href}
                                aria-current={current ? 'page' : undefined}
                                className={cn(
                                    base,
                                    current
                                        ? 'text-brand-green'
                                        : 'text-muted-foreground hover:bg-accent hover:text-foreground',
                                )}
                            >
                                <Icon aria-hidden="true" className="size-4" />
                                <span>{label}</span>
                            </Link>
                        </li>
                    );
                })}
            </ul>
        </nav>
    );
}

/** Public resident shell. Administrative users continue to use AppLayout. */
export default function ResidentLayout({ children }: { children: ReactNode }) {
    const { auth } = usePage().props;
    const unread = auth.unreadNotifications;

    return (
        <div className="min-h-svh bg-background text-foreground">
            <a
                href="#resident-main"
                className="sr-only focus:not-sr-only focus:absolute focus:top-2 focus:left-2 focus:z-50 focus:rounded focus:bg-background focus:px-3 focus:py-2"
            >
                Skip to content
            </a>
            <OfflineBanner />
            <header className="sticky top-0 z-30 border-b bg-background/95 backdrop-blur">
                <div className="mx-auto flex h-16 max-w-6xl items-center gap-3 px-4 lg:px-6">
                    <Link
                        href="/home"
                        className="flex items-center gap-2 rounded-lg focus-visible:ring-2 focus-visible:ring-brand-green focus-visible:outline-none"
                    >
                        <span className="grid size-9 shrink-0 place-items-center rounded-full bg-brand-green p-0.5">
                            <BrandMark
                                size={34}
                                variant="paknaan"
                                className="size-full"
                            />
                        </span>
                        <span className="grid leading-tight">
                            <span className="text-sm font-extrabold tracking-tight">
                                Paknaan PRISMS
                            </span>
                            <span className="text-[11px] text-muted-foreground">
                                Barangay Paknaan, Mandaue City
                            </span>
                        </span>
                    </Link>
                    <div className="ml-auto hidden md:block">
                        <Navigation />
                    </div>
                    <ThemeToggle />
                    <Link
                        href="/notifications"
                        className="relative inline-flex size-11 items-center justify-center rounded-full hover:bg-accent focus-visible:ring-2 focus-visible:ring-brand-green focus-visible:outline-none"
                        aria-label={
                            unread > 0
                                ? `Notifications, ${unread} unread`
                                : 'Notifications'
                        }
                    >
                        <Bell aria-hidden="true" className="size-5" />
                        {unread > 0 && (
                            <span className="absolute top-1 right-1 min-w-5 rounded-full bg-brand-green px-1 text-center text-xs font-bold text-white">
                                {unread}
                            </span>
                        )}
                    </Link>
                    <Link
                        href="/profile"
                        className="hidden size-9 items-center justify-center rounded-full bg-accent text-brand-green hover:bg-emerald-100 md:inline-flex"
                        aria-label="Open account"
                    >
                        <UserRound aria-hidden="true" className="size-4" />
                    </Link>
                </div>
            </header>
            <main
                id="resident-main"
                tabIndex={-1}
                className="mx-auto w-full max-w-6xl px-4 py-6 pb-24 outline-none md:pb-8 lg:px-6 lg:py-8"
            >
                {children}
            </main>
            <div className="fixed inset-x-0 bottom-0 z-30 border-t bg-background/95 pb-[env(safe-area-inset-bottom)] backdrop-blur md:hidden">
                <Navigation mobile />
            </div>
        </div>
    );
}
