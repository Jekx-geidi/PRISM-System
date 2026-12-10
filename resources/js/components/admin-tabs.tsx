import { Link, usePage } from '@inertiajs/react';

const TABS = [
    { label: 'Accounts', href: '/admin/users' },
    { label: 'Services', href: '/admin/services' },
    { label: 'Staff schedules', href: '/admin/staff' },
];

/** Secondary navigation between the admin areas (PRD R01, R13, R14). */
export default function AdminTabs() {
    const { url } = usePage();
    const path = url.split('?')[0];

    return (
        <nav aria-label="Administration" className="-mx-1 overflow-x-auto">
            <ul className="flex gap-1 px-1">
                {TABS.map((tab) => {
                    const current =
                        path === tab.href || path.startsWith(`${tab.href}/`);

                    return (
                        <li key={tab.href}>
                            <Link
                                href={tab.href}
                                aria-current={current ? 'page' : undefined}
                                className={`inline-flex min-h-11 items-center rounded-lg px-3 text-sm font-medium whitespace-nowrap ${
                                    current
                                        ? 'bg-primary text-primary-foreground'
                                        : 'hover:bg-accent'
                                }`}
                            >
                                {tab.label}
                            </Link>
                        </li>
                    );
                })}
            </ul>
        </nav>
    );
}
