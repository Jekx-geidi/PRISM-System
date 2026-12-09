import { Head, Link, usePage } from '@inertiajs/react';
import {
    Bell,
    ChevronRight,
    ClipboardCheck,
    FilePlus2,
    FileText,
    Hourglass,
    ShieldCheck,
    Stamp,
    UserRound,
    Users,
    type LucideIcon,
} from 'lucide-react';
import type { ReactNode } from 'react';
import EmptyState from '@/components/empty-state';
import StatusBadge from '@/components/status-badge';
import { formatDate } from '@/lib/datetime';
import { cn } from '@/lib/utils';

type RequestRow = {
    id: string;
    reference: string;
    type: string;
    status: string;
    created_at: string | null;
};

type Props = {
    resident: { reference: string; residency_status: string } | null;
    recentRequests: RequestRow[];
    queues: { key: string; count: number }[];
    accounts: { staff: number; disabled: number } | null;
};

const ROLE_LABELS: Record<string, string> = {
    resident: 'Resident',
    secretary: 'Barangay Secretary',
    captain: 'Barangay Captain',
    councilor: 'Councilor',
    admin: 'System Administrator',
};

const QUEUES: Record<
    string,
    { label: string; href: string; icon: LucideIcon }
> = {
    pending_residents: {
        label: 'Residents to verify',
        href: '/staff/residents?status=pending',
        icon: Users,
    },
    certificates_submitted: {
        label: 'Requests to review',
        href: '/staff/certificates?status=submitted',
        icon: ClipboardCheck,
    },
    certificates_approved: {
        label: 'Approved, ready to issue',
        href: '/staff/certificates?status=approved',
        icon: Stamp,
    },
    certificates_under_review: {
        label: 'Awaiting your approval',
        href: '/staff/certificates?status=under_review',
        icon: Hourglass,
    },
};

function greeting(): string {
    const hour = Number(
        new Intl.DateTimeFormat('en-PH', {
            hour: 'numeric',
            hourCycle: 'h23',
            timeZone: 'Asia/Manila',
        }).format(new Date()),
    );

    if (hour < 12) {
        return 'Good morning';
    }

    return hour < 18 ? 'Good afternoon' : 'Good evening';
}

function Section({
    id,
    title,
    action,
    children,
}: {
    id: string;
    title: string;
    action?: ReactNode;
    children: ReactNode;
}) {
    return (
        <section aria-labelledby={id} className="grid gap-3">
            <div className="flex items-center justify-between">
                <h2 id={id} className="font-semibold">
                    {title}
                </h2>
                {action}
            </div>
            {children}
        </section>
    );
}

function ActionTile({
    href,
    icon: Icon,
    label,
    hint,
}: {
    href: string;
    icon: LucideIcon;
    label: string;
    hint: string;
}) {
    return (
        <Link
            href={href}
            className="grid min-h-28 tap content-start gap-3 rounded-2xl border bg-card p-4 shadow-xs hover:border-brand-green/50 focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none"
        >
            <span className="grid size-10 place-items-center rounded-xl bg-accent text-accent-foreground">
                <Icon aria-hidden="true" className="size-5" />
            </span>
            <span>
                <span className="block font-semibold">{label}</span>
                <span className="block text-xs text-muted-foreground">
                    {hint}
                </span>
            </span>
        </Link>
    );
}

function VerificationCard({
    resident,
}: {
    resident: NonNullable<Props['resident']>;
}) {
    if (resident.residency_status === 'verified') {
        return null;
    }

    const rejected = resident.residency_status === 'rejected';

    return (
        <section
            aria-labelledby="verification-heading"
            className={cn(
                'grid gap-2 rounded-2xl border p-4',
                rejected
                    ? 'border-red-200 bg-red-50 text-red-950'
                    : 'border-amber-200 bg-amber-50 text-amber-950',
            )}
        >
            <div className="flex items-center justify-between gap-3">
                <h2 id="verification-heading" className="font-semibold">
                    Residency verification
                </h2>
                <StatusBadge status={resident.residency_status} />
            </div>
            <p className="text-sm">
                {rejected
                    ? 'Your registration could not be verified. Please visit the barangay hall for help.'
                    : 'Bring a valid ID to the barangay hall and quote your reference. You can request certificates once verified.'}
            </p>
            <p className="text-sm font-semibold">
                Reference: {resident.reference}
            </p>
        </section>
    );
}

function ResidentDashboard({
    resident,
    recentRequests,
}: Pick<Props, 'resident' | 'recentRequests'>) {
    return (
        <>
            {resident && <VerificationCard resident={resident} />}

            <Section id="quick-heading" title="What do you need?">
                <div className="grid grid-cols-2 gap-3 md:grid-cols-4">
                    <ActionTile
                        href="/services"
                        icon={FilePlus2}
                        label="Request"
                        hint="Certificates and services"
                    />
                    <ActionTile
                        href="/certificates"
                        icon={FileText}
                        label="My requests"
                        hint="Status and downloads"
                    />
                    <ActionTile
                        href="/notifications"
                        icon={Bell}
                        label="Updates"
                        hint="Notifications"
                    />
                    <ActionTile
                        href="/profile"
                        icon={UserRound}
                        label="Profile"
                        hint="Your registry record"
                    />
                </div>
            </Section>

            <Section
                id="recent-heading"
                title="Recent requests"
                action={
                    recentRequests.length > 0 && (
                        <Link
                            href="/certificates"
                            className="text-sm font-medium text-brand-green underline-offset-4 hover:underline"
                        >
                            See all
                        </Link>
                    )
                }
            >
                {recentRequests.length === 0 ? (
                    <EmptyState title="No requests yet">
                        Your certificate requests will show up here.
                    </EmptyState>
                ) : (
                    <ul className="grid gap-2">
                        {recentRequests.map((r) => (
                            <li key={r.id}>
                                <Link
                                    href={`/certificates/${r.id}`}
                                    className="flex min-h-14 tap items-center justify-between gap-3 rounded-2xl border bg-card p-4 hover:border-brand-green/50 focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none"
                                >
                                    <span className="grid min-w-0">
                                        <span className="truncate font-medium">
                                            {r.type}
                                        </span>
                                        <span className="text-xs text-muted-foreground">
                                            {r.reference} ·{' '}
                                            {formatDate(r.created_at)}
                                        </span>
                                    </span>
                                    <StatusBadge status={r.status} />
                                </Link>
                            </li>
                        ))}
                    </ul>
                )}
            </Section>
        </>
    );
}

function StaffDashboard({
    queues,
    accounts,
    isCouncilor,
}: Pick<Props, 'queues' | 'accounts'> & { isCouncilor: boolean }) {
    return (
        <>
            {queues.length > 0 && (
                <Section id="queues-heading" title="Your queues">
                    <ul className="grid gap-3">
                        {queues.map((q) => {
                            const copy = QUEUES[q.key];

                            if (!copy) {
                                return null;
                            }

                            const Icon = copy.icon;

                            return (
                                <li key={q.key}>
                                    <Link
                                        href={copy.href}
                                        className="flex min-h-16 tap items-center gap-4 rounded-2xl border bg-card p-4 hover:border-brand-green/50 focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none"
                                    >
                                        <span className="grid size-11 shrink-0 place-items-center rounded-xl bg-accent text-accent-foreground">
                                            <Icon
                                                aria-hidden="true"
                                                className="size-5"
                                            />
                                        </span>
                                        <span className="flex-1 font-medium">
                                            {copy.label}
                                        </span>
                                        <span
                                            className={cn(
                                                'min-w-10 rounded-full px-3 py-1 text-center text-lg font-bold',
                                                q.count > 0
                                                    ? 'bg-brand-green text-white'
                                                    : 'bg-slate-100 text-slate-600',
                                            )}
                                        >
                                            {q.count}
                                        </span>
                                        <ChevronRight
                                            aria-hidden="true"
                                            className="size-4 text-muted-foreground"
                                        />
                                    </Link>
                                </li>
                            );
                        })}
                    </ul>
                </Section>
            )}

            {accounts && (
                <Section id="accounts-heading" title="Accounts">
                    <div className="grid grid-cols-2 gap-3">
                        <div className="rounded-2xl border bg-card p-4">
                            <p className="text-3xl font-bold">
                                {accounts.staff}
                            </p>
                            <p className="text-sm text-muted-foreground">
                                Active staff
                            </p>
                        </div>
                        <div className="rounded-2xl border bg-card p-4">
                            <p className="text-3xl font-bold">
                                {accounts.disabled}
                            </p>
                            <p className="text-sm text-muted-foreground">
                                Disabled accounts
                            </p>
                        </div>
                    </div>
                    <Link
                        href="/admin/users"
                        className="inline-flex h-12 items-center justify-center gap-2 rounded-xl bg-primary px-4 font-semibold text-primary-foreground focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 focus-visible:outline-none"
                    >
                        <ShieldCheck aria-hidden="true" className="size-5" />
                        Manage accounts
                    </Link>
                </Section>
            )}

            {isCouncilor && queues.length === 0 && (
                <EmptyState title="No assigned work yet">
                    Concerns and projects assigned to your committee will appear
                    here.
                </EmptyState>
            )}
        </>
    );
}

export default function Home({
    resident,
    recentRequests,
    queues,
    accounts,
}: Props) {
    const { auth } = usePage().props;
    const roles = auth.user.roles;
    const primaryRole =
        ['captain', 'secretary', 'councilor', 'admin', 'resident'].find((r) =>
            roles.includes(r),
        ) ?? 'resident';
    const firstName = auth.user.name.split(' ')[0];

    return (
        <>
            <Head title="Home" />
            <div className="bg-brand-ink pb-10 text-white">
                <div className="mx-auto grid max-w-3xl gap-1 px-4 pt-4">
                    <p className="text-sm text-white/70">{greeting()},</p>
                    <h1 className="text-2xl font-bold tracking-tight">
                        {firstName}
                    </h1>
                    <p className="mt-1 inline-flex w-fit items-center rounded-full bg-brand-lime/15 px-3 py-1 text-xs font-semibold text-brand-lime">
                        {ROLE_LABELS[primaryRole]}
                    </p>
                </div>
            </div>

            <div className="mx-auto -mt-6 grid w-full max-w-3xl gap-6 rounded-t-3xl bg-slate-50 px-4 pt-6 dark:bg-background">
                {auth.user.is_staff ? (
                    <StaffDashboard
                        queues={queues}
                        accounts={accounts}
                        isCouncilor={roles.includes('councilor')}
                    />
                ) : (
                    <ResidentDashboard
                        resident={resident}
                        recentRequests={recentRequests}
                    />
                )}
            </div>
        </>
    );
}
