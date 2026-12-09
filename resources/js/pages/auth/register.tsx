import { Form, Head } from '@inertiajs/react';
import { BadgeCheck } from 'lucide-react';
import InputError from '@/components/input-error';
import PasswordInput from '@/components/password-input';
import TextLink from '@/components/text-link';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { login } from '@/routes';
import { store } from '@/routes/register';

type Props = {
    passwordRules: string;
};

const field = 'h-12 text-base';

export default function Register({ passwordRules }: Props) {
    return (
        <>
            <Head title="Register" />

            <p className="flex gap-3 rounded-xl bg-accent p-3 text-sm text-accent-foreground">
                <BadgeCheck
                    aria-hidden="true"
                    className="mt-0.5 size-5 shrink-0"
                />
                After you sign up, barangay staff verify your residency. You can
                request certificates once you are verified.
            </p>

            <Form
                {...store.form()}
                resetOnSuccess={['password', 'password_confirmation']}
                disableWhileProcessing
                className="grid gap-6"
            >
                {({ processing, errors }) => (
                    <>
                        <fieldset className="grid gap-4">
                            <legend className="mb-3 text-sm font-semibold tracking-wide text-muted-foreground uppercase">
                                Your name
                            </legend>
                            <div className="grid gap-2">
                                <Label htmlFor="given_name">Given name</Label>
                                <Input
                                    id="given_name"
                                    type="text"
                                    required
                                    autoFocus
                                    autoComplete="given-name"
                                    name="given_name"
                                    className={field}
                                />
                                <InputError message={errors.given_name} />
                            </div>
                            <div className="grid gap-2">
                                <Label htmlFor="family_name">Family name</Label>
                                <Input
                                    id="family_name"
                                    type="text"
                                    required
                                    autoComplete="family-name"
                                    name="family_name"
                                    className={field}
                                />
                                <InputError message={errors.family_name} />
                            </div>
                        </fieldset>

                        <fieldset className="grid gap-4">
                            <legend className="mb-3 text-sm font-semibold tracking-wide text-muted-foreground uppercase">
                                Your account
                            </legend>
                            <div className="grid gap-2">
                                <Label htmlFor="email">Email address</Label>
                                <Input
                                    id="email"
                                    type="email"
                                    required
                                    autoComplete="email"
                                    inputMode="email"
                                    name="email"
                                    placeholder="juan@example.com"
                                    className={field}
                                />
                                <InputError message={errors.email} />
                            </div>
                            <div className="grid gap-2">
                                <Label htmlFor="password">Password</Label>
                                <PasswordInput
                                    id="password"
                                    required
                                    autoComplete="new-password"
                                    name="password"
                                    passwordrules={passwordRules}
                                    className={field}
                                />
                                <InputError message={errors.password} />
                            </div>
                            <div className="grid gap-2">
                                <Label htmlFor="password_confirmation">
                                    Confirm password
                                </Label>
                                <PasswordInput
                                    id="password_confirmation"
                                    required
                                    autoComplete="new-password"
                                    name="password_confirmation"
                                    passwordrules={passwordRules}
                                    className={field}
                                />
                                <InputError
                                    message={errors.password_confirmation}
                                />
                            </div>
                        </fieldset>

                        <section
                            aria-labelledby="privacy-heading"
                            className="grid gap-3 rounded-xl border p-4 text-sm"
                        >
                            <h2 id="privacy-heading" className="font-semibold">
                                Privacy notice (DRAFT — pending approval)
                            </h2>
                            <p className="text-muted-foreground">
                                Barangay Paknaan staff will use your name and
                                contact details to verify residency and process
                                your requests. The approved notice, retention
                                periods and your data rights will be published
                                here before real data is collected. This pilot
                                uses synthetic accounts only.
                            </p>
                            <div className="flex min-h-11 items-start gap-3">
                                <Checkbox
                                    id="privacy_acknowledged"
                                    name="privacy_acknowledged"
                                    required
                                    className="mt-0.5"
                                />
                                <Label htmlFor="privacy_acknowledged">
                                    I have read the privacy notice
                                </Label>
                            </div>
                            <InputError message={errors.privacy_acknowledged} />
                        </section>

                        <Button
                            type="submit"
                            className="h-12 w-full text-base"
                            data-test="register-user-button"
                        >
                            {processing && <Spinner />}
                            Create account
                        </Button>

                        <p className="text-center text-sm text-muted-foreground">
                            Already have an account?{' '}
                            <TextLink href={login()}>Log in</TextLink>
                        </p>
                    </>
                )}
            </Form>
        </>
    );
}

Register.layout = {
    title: 'Create your account',
    description: 'For residents of Barangay Paknaan.',
};
