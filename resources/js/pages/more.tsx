import { Head, Link, router, usePage } from '@inertiajs/react';
import { ChevronRight } from 'lucide-react';
import Heading from '@/components/heading';
import InstallAppButton from '@/components/install-app-button';
import { Button } from '@/components/ui/button';
import { clearAppCaches } from '@/lib/pwa';
import { logout } from '@/routes';

type Entry = { label: string; href: string };

export default function More() {
    const { auth } = usePage().props;

    const entries: Entry[] = [
        { label: 'Account settings', href: '/settings/profile' },
        { label: 'Password and two-factor', href: '/settings/security' },
        { label: 'Appearance', href: '/settings/appearance' },
    ];

    if (auth.can.manageRegistry) {
        entries.unshift(
            { label: 'Resident registry', href: '/staff/residents' },
            { label: 'Households', href: '/staff/households' },
        );
    }

    if (auth.can.manageAccounts) {
        entries.unshift({ label: 'Accounts', href: '/admin/users' });
    }

    // Full-page form post: logout lands on the Blade welcome page, which Inertia cannot render.
    const signOut = async () => {
        await clearAppCaches();
        router.flushAll();
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = logout.url();
        const token = document.createElement('input');
        token.type = 'hidden';
        token.name = '_token';
        token.value =
            document
                .querySelector('meta[name="csrf-token"]')
                ?.getAttribute('content') ?? '';
        form.append(token);
        document.body.append(form);
        form.submit();
    };

    return (
        <>
            <Head title="More" />
            <div className="mx-auto grid w-full max-w-xl gap-6 p-4">
                <Heading title="More" />
                <ul className="divide-y rounded-xl border">
                    {entries.map((entry) => (
                        <li key={entry.href}>
                            <Link
                                href={entry.href}
                                className="flex min-h-14 tap items-center justify-between px-4 hover:bg-accent"
                            >
                                {entry.label}
                                <ChevronRight
                                    aria-hidden="true"
                                    className="size-4 text-muted-foreground"
                                />
                            </Link>
                        </li>
                    ))}
                </ul>
                <InstallAppButton />
                <Button
                    type="button"
                    variant="outline"
                    className="h-12"
                    onClick={() => void signOut()}
                >
                    Log out
                </Button>
            </div>
        </>
    );
}
