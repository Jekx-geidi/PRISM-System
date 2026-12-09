import { Link } from '@inertiajs/react';
import BrandMark from '@/components/brand-mark';
import { home } from '@/routes';
import type { AuthLayoutProps } from '@/types';

/**
 * Login, register and account recovery: branded dark header, form on a light sheet.
 */
export default function AuthSimpleLayout({
    children,
    title,
    description,
}: AuthLayoutProps) {
    return (
        <div className="flex min-h-svh flex-col bg-brand-ink">
            <header className="relative overflow-hidden px-6 pt-10 pb-16 text-white">
                <div
                    aria-hidden="true"
                    className="pointer-events-none absolute -top-24 left-1/2 size-80 -translate-x-1/2 rounded-full bg-brand-green/30 blur-3xl"
                />
                <Link
                    href={home()}
                    className="relative mx-auto flex w-fit items-center gap-3 rounded-lg focus-visible:ring-2 focus-visible:ring-brand-lime focus-visible:outline-none"
                >
                    <BrandMark size={56} />
                    <span className="grid leading-tight">
                        <span className="text-2xl font-extrabold tracking-tight">
                            PRISM
                        </span>
                        <span className="text-sm font-medium text-brand-lime">
                            Barangay Paknaan
                        </span>
                    </span>
                </Link>
            </header>

            <main
                id="main"
                className="relative -mt-8 flex-1 rounded-t-3xl bg-background px-6 pt-8 pb-10"
            >
                <div className="mx-auto grid w-full max-w-sm gap-6">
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
