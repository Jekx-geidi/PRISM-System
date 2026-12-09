import { Head, Link, usePage } from '@inertiajs/react';
import {
    Bell,
    ChevronRight,
    ClipboardCheck,
    FilePlus2,
    FileText,
    Hourglass,
    Search,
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
            className="grid min-h-20 tap content-center gap-1 rounded-xl border bg-card p-3 text-center shadow-xs hover:border-brand-green/50 focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none"
        >
            <span className="mx-auto grid size-9 place-items-center rounded-xl bg-accent text-brand-green">
                <Icon aria-hidden="true" className="size-4" />
            </span>
            <span>
                <span className="block text-xs font-semibold">{label}</span>
                <span className="block text-[10px] text-muted-foreground">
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

            <Link
                href="/services"
                className="flex h-11 items-center gap-2 rounded-xl bg-emerald-950/6 px-3 text-sm text-slate-700 focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none dark:bg-emerald-50/10 dark:text-slate-100"
            >
                <Search
                    aria-hidden="true"
                    className="size-4 text-brand-green"
                />
                Search barangay services…
            </Link>

            <section className="grid min-h-36 content-end overflow-hidden rounded-2xl bg-brand-deep p-4 text-white shadow-sm">
                <p className="text-xs font-semibold tracking-wide text-brand-lime uppercase">
                    Serbisyo para sa tanan
                </p>
                <h2 className="mt-1 max-w-56 text-xl leading-tight font-bold">
                    Maayong adlaw, Ka Paknaan!
                </h2>
                <p className="mt-1 max-w-64 text-xs text-white/75">
                    Your barangay services, now at your fingertips.
                </p>
                <span className="mt-4 inline-flex w-fit rounded-full bg-white px-5 py-2 text-xs font-semibold text-brand-deep">
                    Explore services
                </span>
            </section>

            <Section id="services-heading" title="Barangay Services">
                <div className="grid grid-cols-4 gap-2">
                    <ActionTile
                        href="/services"
                        icon={FilePlus2}
                        label="Clearance"
                        hint="Request"
                    />
                    <ActionTile
                        href="/services"
                        icon={FileText}
                        label="Residency"
                        hint="Request"
                    />
                    <ActionTile
                        href="/services"
                        icon={ShieldCheck}
                        label="Indigency"
                        hint="Request"
                    />
                    <ActionTile
                        href="/services"
                        icon={UserRound}
                        label="Barangay ID"
                        hint="Request"
                    />
                    <ActionTile
                        href="/certificates"
                        icon={FileText}
                        label="My requests"
                        hint="Track status"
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
                        hint="My details"
                    />
                    <ActionTile
                        href="/services"
                        icon={ChevronRight}
                        label="More services"
                        hint="View all"
                    />
                </div>
            </Section>

            <Section id="quick-heading" title="Quick actions">
                <div className="grid grid-cols-2 gap-3">
                    <ActionTile
                        href="/certificates"
                        icon={FilePlus2}
                        label="Request a certificate"
                        hint="Start an online request"
                    />
                    <ActionTile
                        href="/notifications"
                        icon={Bell}
                        label="My updates"
                        hint="See request progress"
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

            <Section id="announcements-heading" title="Barangay Announcements">
                <div className="rounded-xl border border-dashed bg-card p-4 text-sm text-muted-foreground">
                    No announcements have been published yet.
                </div>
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
            <div className="mx-auto grid w-full max-w-6xl gap-6 px-4 py-6 lg:px-7 lg:py-7">
                <div className="flex flex-wrap items-end justify-between gap-4 border-b pb-5">
                    <div className="grid gap-1">
                        <p className="text-sm text-muted-foreground">
                            {greeting()},
                        </p>
                        <h1 className="text-2xl font-bold tracking-tight">
                            {firstName}
                        </h1>
                    </div>
                    <p className="inline-flex w-fit items-center rounded-full border border-brand-green/25 bg-brand-lime/10 px-3 py-1 text-xs font-semibold text-brand-deep">
                        {ROLE_LABELS[primaryRole]}
                    </p>
                </div>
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
