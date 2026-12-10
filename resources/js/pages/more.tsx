import { Head, Link, usePage } from '@inertiajs/react';
import { ChevronRight } from 'lucide-react';
import Heading from '@/components/heading';
import InstallAppButton from '@/components/install-app-button';
import LogoutButton from '@/components/logout-button';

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
        entries.unshift(
            { label: 'Accounts', href: '/admin/users' },
            {
                label: 'Services and staff assignments',
                href: '/admin/services',
            },
            { label: 'Staff schedules', href: '/admin/staff' },
        );
    }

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
                <LogoutButton />
            </div>
        </>
    );
}
