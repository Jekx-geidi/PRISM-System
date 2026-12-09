import { Head, Link, usePage } from '@inertiajs/react';
import { login, register } from '@/routes';

export default function Welcome() {
    const { auth } = usePage().props;

    return (
        <>
            <Head title="Welcome" />
            <main className="mx-auto grid min-h-svh max-w-md content-center gap-6 p-6">
                <div>
                    <p className="text-sm font-medium text-sky-800">
                        Barangay Paknaan
                    </p>
                    <h1 className="text-3xl font-bold tracking-tight">PRISM</h1>
                    <p className="mt-2 text-muted-foreground">
                        Request certificates, report concerns and follow their
                        status from your phone.
                    </p>
                </div>
                <p className="rounded-xl bg-amber-50 p-3 text-sm text-amber-950">
                    Pilot system. Use test accounts only; do not enter real
                    personal information.
                </p>
                <div className="grid gap-3">
                    {auth?.user ? (
                        <Link
                            href="/home"
                            className="inline-flex min-h-12 items-center justify-center rounded-lg bg-sky-700 px-4 font-medium text-white"
                        >
                            Go to Home
                        </Link>
                    ) : (
                        <>
                            <Link
                                href={login()}
                                className="inline-flex min-h-12 items-center justify-center rounded-lg bg-sky-700 px-4 font-medium text-white"
                            >
                                Log in
                            </Link>
                            <Link
                                href={register()}
                                className="inline-flex min-h-12 items-center justify-center rounded-lg border px-4 font-medium"
                            >
                                Create an account
                            </Link>
                        </>
                    )}
                </div>
                <p className="text-xs text-muted-foreground">
                    PRISM does not handle emergencies. For emergencies, contact
                    the barangay hotline posted at the barangay hall.
                </p>
            </main>
        </>
    );
}
