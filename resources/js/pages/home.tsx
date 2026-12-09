import { Head, Link, usePage } from '@inertiajs/react';
import {
    Bell,
    ChevronRight,
    ClipboardCheck,
    FilePlus2,
    FileText,
    FileWarning,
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
import BrandMark from '@/components/brand-mark';
import StatusBadge from '@/components/status-badge';
import { formatDate } from '@/lib/datetime';
import { cn } from '@/lib/utils';
import barangayHall from '../../../barangay.jpg';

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
    unavailable,
    icon: Icon,
    label,
    hint,
}: {
    href?: string;
    unavailable?: string;
    icon: LucideIcon;
    label: string;
    hint: string;
}) {
    const className =
        'grid min-h-20 content-center gap-1 rounded-xl border bg-card p-3 text-center shadow-xs';

    if (unavailable) {
        return (
            <span
                aria-disabled="true"
                title={unavailable}
                className={cn(className, 'cursor-not-allowed opacity-75')}
            >
                <span className="mx-auto grid size-9 place-items-center rounded-xl bg-accent text-brand-green">
                    <Icon aria-hidden="true" className="size-4" />
                </span>
                <span>
                    <span className="block text-xs font-semibold">{label}</span>
                    <span className="block text-[10px] text-muted-foreground">
                        Coming soon
                    </span>
                </span>
            </span>
        );
    }

    return (
        <Link
            href={href ?? '/home'}
            className={cn(
                className,
                'tap hover:border-brand-green/50 focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none',
            )}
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

            <div
                aria-disabled="true"
                title="Service search will be available when appointment booking is configured."
                className="flex h-11 cursor-not-allowed items-center gap-2 rounded-xl bg-emerald-950/6 px-3 text-sm text-slate-600 dark:bg-emerald-50/10 dark:text-slate-300"
            >
                <Search
                    aria-hidden="true"
                    className="size-4 text-brand-green"
                />
                Search barangay services…
            </div>

            <section className="relative grid min-h-44 content-end overflow-hidden rounded-2xl bg-brand-deep p-4 text-white shadow-sm">
                <img
                    src={barangayHall}
                    alt="Barangay Paknaan hall"
                    className="absolute inset-0 h-full w-full object-cover opacity-45"
                />
                <div className="absolute inset-0 bg-linear-to-r from-brand-deep via-brand-deep/80 to-brand-deep/15" />
                <span className="absolute right-5 bottom-4 grid size-28 place-items-center rounded-full border-4 border-emerald-500/90 bg-brand-deep/35 p-1 shadow-lg sm:right-8 sm:size-32">
                    <BrandMark
                        size={120}
                        variant="paknaan"
                        className="size-full"
                    />
                </span>
                <div className="relative">
                    <p className="text-xs font-semibold tracking-wide text-brand-lime uppercase">
                        Serbisyo para sa tanan
                    </p>
                    <h2 className="mt-1 max-w-56 text-xl leading-tight font-bold">
                        Maayong adlaw, Ka Paknaan!
                    </h2>
                    <p className="mt-1 max-w-64 text-xs text-white/80">
                        Your barangay services, now at your fingertips.
                    </p>
                    <span className="mt-4 inline-flex w-fit rounded-full bg-white px-5 py-2 text-xs font-semibold text-brand-deep">
                        Appointments coming soon
                    </span>
                </div>
            </section>

            <Section id="services-heading" title="Barangay Services">
                <div className="grid grid-cols-4 gap-2">
                    <ActionTile
                        unavailable="Service appointment booking is not available in this pilot yet."
                        icon={FilePlus2}
                        label="Clearance"
                        hint="Request"
                    />
                    <ActionTile
                        unavailable="Service appointment booking is not available in this pilot yet."
                        icon={FileText}
                        label="Residency"
                        hint="Request"
                    />
                    <ActionTile
                        unavailable="Service appointment booking is not available in this pilot yet."
                        icon={ShieldCheck}
                        label="Indigency"
                        hint="Request"
                    />
                    <ActionTile
                        unavailable="Service appointment booking is not available in this pilot yet."
                        icon={UserRound}
                        label="Barangay ID"
                        hint="Request"
                    />
                    <ActionTile
                        unavailable="Business clearance appointment booking is not available in this pilot yet."
                        icon={FileText}
                        label="Business Clearance"
                        hint="Appointment"
                    />
                    <ActionTile
                        unavailable="First-Time Jobseeker appointment booking is not available in this pilot yet."
                        icon={Bell}
                        label="First-Time Jobseeker"
                        hint="Appointment"
                    />
                    <ActionTile
                        unavailable="Confidential blotter appointment booking is not available in this pilot yet."
                        icon={UserRound}
                        label="Blotter Booking"
                        hint="Confidential"
                    />
                    <ActionTile
                        unavailable="Additional service appointment booking is not available in this pilot yet."
                        icon={ChevronRight}
                        label="More services"
                        hint="View all"
                    />
                </div>
            </Section>

            <Section id="quick-heading" title="Quick actions">
                <div className="grid grid-cols-2 gap-3 sm:grid-cols-3">
                    <ActionTile
                        unavailable="Concern reporting is not available in this pilot yet."
                        icon={FileWarning}
                        label="Report a Concern"
                        hint="Community concern"
                    />
                    <ActionTile
                        unavailable="Appointment booking is not available in this pilot yet."
                        icon={Hourglass}
                        label="My Bookings"
                        hint="Appointment history"
                    />
                    <ActionTile
                        unavailable="PRISMS AI is not available in this pilot yet."
                        icon={Search}
                        label="Ask PRISMS AI"
                        hint="Barangay help"
                    />
                </div>
            </Section>

            <Section id="appointments-heading" title="Upcoming appointments">
                <EmptyState title="No upcoming appointments">
                    Your confirmed barangay appointments will appear here.
                </EmptyState>
            </Section>

            <Section
                id="recent-heading"
                title="Existing document requests"
                action={
                    recentRequests.length > 0 && (
                        <Link
                            href="/certificates"
                            className="text-sm font-medium text-brand-green underline-offset-4 hover:underline"
                        >
                            View history
                        </Link>
                    )
                }
            >
                {recentRequests.length === 0 ? (
                    <EmptyState title="No existing document requests">
                        Existing certificate requests will show up here.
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
