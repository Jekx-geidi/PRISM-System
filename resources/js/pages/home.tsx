import { Head, Link, usePage } from '@inertiajs/react';
import {
    Bot,
    CalendarPlus,
    ChevronRight,
    ClipboardCheck,
    FileSearch,
    FileWarning,
    Hourglass,
    Megaphone,
    PhoneCall,
    Search,
    ShieldCheck,
    Stamp,
    ShieldAlert,
    Users,
    type LucideIcon,
} from 'lucide-react';
import type { ReactNode } from 'react';
import EmptyState from '@/components/empty-state';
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
    iconClassName = 'bg-emerald-50 text-brand-green dark:bg-emerald-950/45',
}: {
    href?: string;
    unavailable?: string;
    icon: LucideIcon;
    label: string;
    iconClassName?: string;
}) {
    const className =
        'grid min-h-22 content-center justify-items-center gap-2 rounded-xl p-2 text-center';

    if (unavailable) {
        return (
            <span
                aria-disabled="true"
                title={unavailable}
                className={cn(className, 'cursor-not-allowed opacity-60')}
            >
                <span
                    className={cn(
                        'grid size-11 place-items-center rounded-2xl',
                        iconClassName,
                    )}
                >
                    <Icon aria-hidden="true" className="size-5" />
                </span>
                <span className="text-xs leading-tight font-semibold">
                    {label}
                </span>
            </span>
        );
    }

    return (
        <Link
            href={href ?? '/services'}
            className={cn(
                className,
                'tap hover:bg-accent focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none',
            )}
        >
            <span
                className={cn(
                    'grid size-11 place-items-center rounded-2xl',
                    iconClassName,
                )}
            >
                <Icon aria-hidden="true" className="size-5" />
            </span>
            <span className="text-xs leading-tight font-semibold">{label}</span>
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

            <section className="grid overflow-hidden rounded-2xl bg-brand-deep text-white shadow-sm md:grid-cols-2">
                <div className="grid min-h-52 content-center p-5 md:p-6">
                    <p className="text-xs font-semibold tracking-wide text-brand-lime uppercase">
                        Serbisyo para sa tanan
                    </p>
                    <h2 className="mt-2 max-w-sm text-2xl leading-tight font-bold">
                        Your barangay, closer to you.
                    </h2>
                    <p className="mt-3 max-w-sm text-sm text-white/85">
                        Book services, report concerns and stay connected.
                    </p>
                    <Link
                        href="/services"
                        className="mt-5 inline-flex min-h-11 w-fit items-center rounded-full bg-white px-4 text-sm font-semibold text-brand-deep hover:bg-emerald-50 focus-visible:ring-2 focus-visible:ring-white focus-visible:outline-none"
                    >
                        Explore services
                    </Link>
                </div>
                <div className="min-h-40 md:min-h-full">
                    <img
                        src={barangayHall}
                        alt="Barangay Paknaan hall"
                        className="h-full w-full object-cover"
                    />
                </div>
            </section>

            <Section id="services-heading" title="Barangay Services">
                <div className="grid grid-cols-4 gap-2">
                    <ActionTile
                        unavailable="Appointment booking is not available in this pilot yet."
                        icon={CalendarPlus}
                        label="Book a Service"
                    />
                    <ActionTile
                        href="/services"
                        icon={FileSearch}
                        label="Document Inquiry"
                        iconClassName="bg-sky-50 text-sky-700 dark:bg-sky-950/45 dark:text-sky-300"
                    />
                    <ActionTile
                        unavailable="Confidential blotter appointment booking is not available in this pilot yet."
                        icon={ShieldAlert}
                        label="File a Blotter"
                        iconClassName="bg-amber-50 text-amber-700 dark:bg-amber-950/45 dark:text-amber-300"
                    />
                    <ActionTile
                        unavailable="Concern reporting is not available in this pilot yet."
                        icon={FileWarning}
                        label="Report a Concern"
                        iconClassName="bg-orange-50 text-orange-700 dark:bg-orange-950/45 dark:text-orange-300"
                    />
                    <ActionTile
                        unavailable="Published barangay announcements are not available in this pilot yet."
                        icon={Megaphone}
                        label="Announcements"
                        iconClassName="bg-violet-50 text-violet-700 dark:bg-violet-950/45 dark:text-violet-300"
                    />
                    <ActionTile
                        unavailable="Appointment history is not available in this pilot yet."
                        icon={Hourglass}
                        label="My Bookings"
                        iconClassName="bg-cyan-50 text-cyan-700 dark:bg-cyan-950/45 dark:text-cyan-300"
                    />
                    <ActionTile
                        unavailable="PRISMS AI is not available in this pilot yet."
                        icon={Bot}
                        label="Ask PRISMS AI"
                        iconClassName="bg-fuchsia-50 text-fuchsia-700 dark:bg-fuchsia-950/45 dark:text-fuchsia-300"
                    />
                    <ActionTile
                        href="/services"
                        icon={ChevronRight}
                        label="More Services"
                    />
                </div>
                <p className="text-xs text-muted-foreground">
                    Document Inquiry and More Services are available now. Other
                    resident workflows will appear once configured.
                </p>
            </Section>

            <section className="flex items-start gap-3 rounded-2xl border border-red-200 bg-red-50 p-4 text-red-950 dark:border-red-900/70 dark:bg-red-950/30 dark:text-red-100">
                <span className="grid size-10 shrink-0 place-items-center rounded-xl bg-red-100 text-red-700 dark:bg-red-900/50 dark:text-red-200">
                    <PhoneCall aria-hidden="true" className="size-5" />
                </span>
                <div>
                    <h2 className="font-semibold">Emergency Assistance</h2>
                    <p className="mt-1 text-sm leading-5 text-red-800 dark:text-red-100/80">
                        Verified emergency hotlines have not been configured.
                        Use your locally verified emergency number or visit the
                        barangay hall for help.
                    </p>
                </div>
            </section>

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
                {auth.user.is_staff ? (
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
                ) : (
                    <div>
                        <h1 className="text-2xl font-bold tracking-tight">
                            Maayong adlaw, {firstName}!{' '}
                            <span aria-hidden="true">👋</span>
                        </h1>
                        <p className="mt-1 text-base text-muted-foreground">
                            What can we help you with today?
                        </p>
                    </div>
                )}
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
