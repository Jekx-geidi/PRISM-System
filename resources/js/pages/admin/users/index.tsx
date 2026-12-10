import { Form, Head } from '@inertiajs/react';
import UserController from '@/actions/App/Http/Controllers/Admin/UserController';
import AdminTabs from '@/components/admin-tabs';
import EmptyState from '@/components/empty-state';
import Heading from '@/components/heading';
import InputError from '@/components/input-error';
import Pagination from '@/components/pagination';
import { statusLabel } from '@/components/status-badge';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import type { Paginated } from '@/types/pagination';

type UserRow = {
    id: string;
    name: string;
    email: string;
    roles: string[];
    disabled: boolean;
    two_factor_enabled: boolean;
    email_verified: boolean;
    is_self: boolean;
};

type Props = {
    users: Paginated<UserRow>;
    filters: { q: string };
    staffRoles: string[];
};

function RoleCheckboxes({
    idPrefix,
    roles,
    checked,
}: {
    idPrefix: string;
    roles: string[];
    checked: string[];
}) {
    return (
        <fieldset className="grid gap-2">
            <legend className="mb-1 text-sm font-medium">Staff roles</legend>
            <div className="flex flex-wrap gap-x-5 gap-y-2">
                {roles.map((role) => (
                    <label
                        key={role}
                        htmlFor={`${idPrefix}-${role}`}
                        className="flex min-h-11 items-center gap-2 text-sm"
                    >
                        <input
                            id={`${idPrefix}-${role}`}
                            type="checkbox"
                            name="roles[]"
                            value={role}
                            defaultChecked={checked.includes(role)}
                            className="size-5"
                        />
                        {statusLabel(role)}
                    </label>
                ))}
            </div>
        </fieldset>
    );
}

function ApprovalCheckbox({ id }: { id: string }) {
    return (
        <label
            htmlFor={id}
            className="flex min-h-11 items-center gap-2 text-sm"
        >
            <input
                id={id}
                type="checkbox"
                name="approval_documented"
                value="1"
                className="size-5"
            />
            Multi-role approval is documented
        </label>
    );
}

export default function UsersIndex({ users, filters, staffRoles }: Props) {
    return (
        <>
            <Head title="Accounts" />
            <div className="mx-auto grid w-full max-w-3xl gap-6 p-4">
                <AdminTabs />
                <Heading
                    title="Accounts"
                    description="Invite staff, assign roles and disable accounts. Registry content is not available here."
                />

                <section
                    aria-labelledby="invite-heading"
                    className="rounded-xl border p-4"
                >
                    <h2 id="invite-heading" className="mb-3 font-semibold">
                        Invite staff member
                    </h2>
                    <Form
                        {...UserController.store.form()}
                        disableWhileProcessing
                        resetOnSuccess
                        className="grid gap-4"
                    >
                        {({ errors }) => (
                            <>
                                <div className="grid gap-2">
                                    <Label htmlFor="invite-name">Name</Label>
                                    <Input
                                        id="invite-name"
                                        name="name"
                                        required
                                    />
                                    <InputError message={errors.name} />
                                </div>
                                <div className="grid gap-2">
                                    <Label htmlFor="invite-email">Email</Label>
                                    <Input
                                        id="invite-email"
                                        name="email"
                                        type="email"
                                        required
                                    />
                                    <InputError message={errors.email} />
                                </div>
                                <RoleCheckboxes
                                    idPrefix="invite-role"
                                    roles={staffRoles}
                                    checked={[]}
                                />
                                <InputError
                                    message={errors.roles ?? errors['roles.0']}
                                />
                                <ApprovalCheckbox id="invite-approval" />
                                <InputError
                                    message={errors.approval_documented}
                                />
                                <Button type="submit" className="h-11">
                                    Send invitation
                                </Button>
                            </>
                        )}
                    </Form>
                </section>

                <Form
                    {...UserController.index.form()}
                    options={{ preserveState: true }}
                    className="flex items-end gap-3"
                >
                    <div className="grid flex-1 gap-2">
                        <Label htmlFor="q">Search accounts</Label>
                        <Input
                            id="q"
                            name="q"
                            type="search"
                            defaultValue={filters.q}
                        />
                    </div>
                    <Button type="submit" className="h-11">
                        Search
                    </Button>
                </Form>

                {users.data.length === 0 ? (
                    <EmptyState title="No accounts found" />
                ) : (
                    <ul className="grid gap-3">
                        {users.data.map((u) => (
                            <li key={u.id} className="rounded-xl border p-4">
                                <p className="font-medium">
                                    {u.name}
                                    {u.is_self && ' (you)'}
                                </p>
                                <p className="text-sm break-all text-muted-foreground">
                                    {u.email}
                                </p>
                                <p className="mt-1 text-sm">
                                    {u.roles.map(statusLabel).join(', ') ||
                                        'No roles'}
                                    {' · '}
                                    {u.disabled ? 'Disabled' : 'Active'}
                                    {' · 2FA '}
                                    {u.two_factor_enabled ? 'on' : 'off'}
                                    {!u.email_verified && ' · invite pending'}
                                </p>

                                {!u.is_self && (
                                    <details className="mt-3">
                                        <summary className="min-h-11 cursor-pointer py-2 text-sm font-medium">
                                            Manage account
                                        </summary>
                                        <Form
                                            {...UserController.update.form(
                                                u.id,
                                            )}
                                            disableWhileProcessing
                                            className="mt-2 grid gap-3"
                                        >
                                            {({ errors }) => (
                                                <>
                                                    <RoleCheckboxes
                                                        idPrefix={`role-${u.id}`}
                                                        roles={staffRoles}
                                                        checked={u.roles}
                                                    />
                                                    {/* Unticked boxes are not submitted; this marks the roles form so none = remove all. */}
                                                    <input
                                                        type="hidden"
                                                        name="roles_submitted"
                                                        value="1"
                                                    />
                                                    <ApprovalCheckbox
                                                        id={`approval-${u.id}`}
                                                    />
                                                    <InputError
                                                        message={
                                                            errors.roles ??
                                                            errors.approval_documented
                                                        }
                                                    />
                                                    <Button
                                                        type="submit"
                                                        variant="outline"
                                                        className="h-11"
                                                    >
                                                        Save roles
                                                    </Button>
                                                </>
                                            )}
                                        </Form>
                                        <Form
                                            {...UserController.update.form(
                                                u.id,
                                            )}
                                            disableWhileProcessing
                                            className="mt-3"
                                        >
                                            <input
                                                type="hidden"
                                                name="disabled"
                                                value={u.disabled ? '0' : '1'}
                                            />
                                            <Button
                                                type="submit"
                                                variant={
                                                    u.disabled
                                                        ? 'outline'
                                                        : 'destructive'
                                                }
                                                className="h-11 w-full"
                                            >
                                                {u.disabled
                                                    ? 'Enable account'
                                                    : 'Disable account'}
                                            </Button>
                                        </Form>
                                    </details>
                                )}
                            </li>
                        ))}
                    </ul>
                )}

                <Pagination page={users} />
            </div>
        </>
    );
}
