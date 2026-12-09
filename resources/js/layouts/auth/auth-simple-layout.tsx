import { Link } from '@inertiajs/react';
import BrandMark from '@/components/brand-mark';
import { home } from '@/routes';
import type { AuthLayoutProps } from '@/types';

/**
 * Login, register and account recovery. Phone: branded header with the form on a light sheet.
 * Desktop: brand panel on the left, form on the right.
 */
export default function AuthSimpleLayout({
    children,
    title,
    description,
}: AuthLayoutProps) {
    return (
        <div className="flex min-h-svh flex-col bg-brand-ink md:grid md:grid-cols-[minmax(0,5fr)_minmax(0,6fr)]">
            <header className="relative overflow-hidden px-6 pt-10 pb-16 text-white md:flex md:flex-col md:justify-center md:p-12 standalone:pt-[calc(2.5rem+env(safe-area-inset-top))]">
                <div
                    aria-hidden="true"
                    className="pointer-events-none absolute -top-24 left-1/2 size-80 -translate-x-1/2 rounded-full bg-brand-green/30 blur-3xl md:top-1/4 md:size-[32rem]"
                />
                <Link
                    href={home()}
                    className="relative mx-auto flex w-fit tap items-center gap-3 rounded-lg focus-visible:ring-2 focus-visible:ring-brand-lime focus-visible:outline-none md:mx-0 md:flex-col md:items-start md:gap-6"
                >
                    <span className="md:hidden">
                        <BrandMark size={56} />
                    </span>
                    <span className="hidden md:block">
                        <BrandMark size={120} />
                    </span>
                    <span className="grid leading-tight">
                        <span className="text-2xl font-extrabold tracking-tight md:text-5xl">
                            PRISM
                        </span>
                        <span className="text-sm font-medium text-brand-lime md:mt-2 md:text-lg">
                            Barangay Paknaan
                        </span>
                    </span>
                </Link>
                <p className="relative mt-6 hidden max-w-sm text-lg text-white/75 md:block">
                    Request certificates, follow every step and get notified,
                    from any phone or computer.
                </p>
            </header>

            <main
                id="main"
                className="relative -mt-8 flex-1 rounded-t-3xl bg-background px-6 pt-8 pb-10 md:mt-0 md:flex md:items-center md:rounded-none md:rounded-l-3xl md:px-12 standalone:pb-[calc(2.5rem+env(safe-area-inset-bottom))]"
            >
                <div className="mx-auto grid w-full max-w-sm gap-6 standalone:motion-safe:animate-page-in">
                    <div className="grid gap-1">
                        <h1 className="text-2xl font-bold tracking-tight">
                            {title}
                        </h1>
                        {description && (
                            <p className="text-muted-foreground">
                                {description}
                            </p>
                        )}
                    </div>
                    {children}
                </div>
            </main>
        </div>
    );
}
