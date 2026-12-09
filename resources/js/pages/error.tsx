import { Head, Link, usePage } from '@inertiajs/react';

const messages: Record<number, { title: string; body: string }> = {
    403: {
        title: 'You do not have access to this page',
        body: 'If you think this is a mistake, contact the barangay office.',
    },
    404: {
        title: 'Page not found',
        body: 'The page or record does not exist, or you cannot view it.',
    },
    409: {
        title: 'This record has changed',
        body: 'Someone else updated it first. Go back, refresh and try again.',
    },
    429: {
        title: 'Too many attempts',
        body: 'Please wait a minute and try again.',
    },
    500: {
        title: 'Something went wrong',
        body: 'Please try again. If it keeps happening, tell the barangay office the reference below.',
    },
    503: {
        title: 'Service unavailable',
        body: 'PRISM is temporarily unavailable. Please try again later.',
    },
};

export default function ErrorPage({
    status,
    correlationId,
}: {
    status: number;
    correlationId: string;
}) {
    const { auth } = usePage().props;
    const message = messages[status] ?? messages[500];

    return (
        <>
            <Head title={message.title} />
            <main className="mx-auto grid min-h-svh max-w-md content-center gap-4 p-6">
                <p className="text-sm font-medium text-muted-foreground">
                    Error {status}
                </p>
                <h1 className="text-2xl font-semibold">{message.title}</h1>
                <p>{message.body}</p>
                <p className="text-xs text-muted-foreground">
                    Reference: {correlationId}
                </p>
                <Link
                    href={auth?.user ? '/home' : '/login'}
                    className="inline-flex min-h-11 items-center justify-center rounded-lg bg-sky-700 px-4 font-medium text-white"
                >
                    {auth?.user ? 'Go to Home' : 'Go to login'}
                </Link>
            </main>
        </>
    );
}
