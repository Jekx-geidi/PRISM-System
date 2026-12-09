import { Head, Link, usePage } from '@inertiajs/react';
import { BellRing, FileText, ShieldCheck } from 'lucide-react';
import BrandMark from '@/components/brand-mark';
import InstallAppButton from '@/components/install-app-button';
import { login, register } from '@/routes';

const FEATURES = [
    {
        icon: FileText,
        title: 'Request certificates',
        text: 'Apply online, no repeated trips to the hall.',
    },
    {
        icon: BellRing,
        title: 'Track every step',
        text: 'Get notified when your request moves forward.',
    },
    {
        icon: ShieldCheck,
        title: 'Verified and private',
        text: 'Staff verify residents; your records stay protected.',
    },
];

export default function Welcome() {
    const { auth } = usePage().props;

    return (
        <>
            <Head title="Welcome" />
            <main
                id="main"
                className="relative flex min-h-svh flex-col overflow-hidden bg-brand-ink text-white"
            >
                <div
                    aria-hidden="true"
                    className="pointer-events-none absolute -top-32 left-1/2 size-[28rem] -translate-x-1/2 rounded-full bg-brand-green/35 blur-3xl"
                />

                <div className="relative mx-auto grid w-full max-w-md flex-1 content-center gap-8 px-6 py-10 md:max-w-5xl md:grid-cols-2 md:items-center md:gap-x-16 md:px-10 standalone:pt-[calc(2.5rem+env(safe-area-inset-top))]">
                    <div className="grid justify-items-center gap-4 text-center md:col-start-1 md:row-span-2 md:justify-items-start md:text-left">
                        <BrandMark size={144} />
                        <div>
                            <p className="text-sm font-semibold tracking-widest text-brand-lime uppercase">
                                Barangay Paknaan
                            </p>
                            <h1 className="mt-1 text-4xl font-extrabold tracking-tight md:text-6xl">
                                PRISM
                            </h1>
                            <p className="mt-3 text-lg text-white/80">
                                Barangay services in your pocket.
                            </p>
                        </div>
                    </div>

                    <ul className="grid gap-3 md:col-start-2">
                        {FEATURES.map(({ icon: Icon, title, text }) => (
                            <li
                                key={title}
                                className="flex items-start gap-3 rounded-2xl bg-white/5 p-4 ring-1 ring-white/10"
                            >
                                <span className="grid size-10 shrink-0 place-items-center rounded-xl bg-brand-green/25 text-brand-lime">
                                    <Icon
                                        aria-hidden="true"
                                        className="size-5"
                                    />
                                </span>
                                <span>
                                    <span className="block font-semibold">
                                        {title}
                                    </span>
                                    <span className="block text-sm text-white/70">
                                        {text}
                                    </span>
                                </span>
                            </li>
                        ))}
                    </ul>

                    <div className="grid gap-3 md:col-start-2">
                        {auth?.user ? (
                            <Link
                                href="/home"
                                className="inline-flex h-12 items-center justify-center rounded-xl bg-brand-lime px-4 font-semibold text-brand-ink focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-brand-ink focus-visible:outline-none"
                            >
                                Go to Home
                            </Link>
                        ) : (
                            <>
                                <Link
                                    href={login()}
                                    className="inline-flex h-12 items-center justify-center rounded-xl bg-brand-lime px-4 font-semibold text-brand-ink focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-brand-ink focus-visible:outline-none"
                                >
                                    Log in
                                </Link>
                                <Link
                                    href={register()}
                                    className="inline-flex h-12 items-center justify-center rounded-xl px-4 font-semibold ring-1 ring-white/40 hover:bg-white/10 focus-visible:ring-2 focus-visible:ring-white focus-visible:outline-none"
                                >
                                    Create an account
                                </Link>
                            </>
                        )}
                        <InstallAppButton tone="dark" />
                    </div>

                    <div className="grid gap-2 text-center text-xs text-white/60 md:col-span-2">
                        <p className="rounded-lg bg-brand-yellow/10 px-3 py-2 text-brand-yellow">
                            Pilot system. Use test accounts only; do not enter
                            real personal information.
                        </p>
                        <p>
                            PRISM does not handle emergencies. Call the barangay
                            hotline posted at the barangay hall.
                        </p>
                    </div>
                </div>
            </main>
        </>
    );
}
