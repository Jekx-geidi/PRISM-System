import { Form, Head } from '@inertiajs/react';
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

export default function Register({ passwordRules }: Props) {
    return (
        <>
            <Head title="Register" />
            <Form
                {...store.form()}
                resetOnSuccess={['password', 'password_confirmation']}
                disableWhileProcessing
                className="flex flex-col gap-6"
            >
                {({ processing, errors }) => (
                    <>
                        <div className="grid gap-6">
                            <div className="grid gap-2">
                                <Label htmlFor="given_name">Given name</Label>
                                <Input
                                    id="given_name"
                                    type="text"
                                    required
                                    autoFocus
                                    autoComplete="given-name"
                                    name="given_name"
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
                                />
                                <InputError message={errors.family_name} />
                            </div>

                            <div className="grid gap-2">
                                <Label htmlFor="email">Email address</Label>
                                <Input
                                    id="email"
                                    type="email"
                                    required
                                    autoComplete="email"
                                    name="email"
                                    placeholder="email@example.com"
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
                                    placeholder="Password"
                                    passwordrules={passwordRules}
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
                                    placeholder="Confirm password"
                                    passwordrules={passwordRules}
                                />
                                <InputError
                                    message={errors.password_confirmation}
                                />
                            </div>

                            <section
                                aria-labelledby="privacy-heading"
                                className="grid gap-3 rounded-xl border p-4 text-sm"
                            >
                                <h2
                                    id="privacy-heading"
                                    className="font-semibold"
                                >
                                    Privacy notice (DRAFT — pending approval)
                                </h2>
                                <p className="text-muted-foreground">
                                    Barangay Paknaan staff will use your name
                                    and contact details to verify residency and
                                    process your requests. The approved notice,
                                    retention periods and your data rights will
                                    be published here before real data is
                                    collected. This pilot uses synthetic
                                    accounts only.
                                </p>
                                <div className="flex items-start gap-3">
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
                                <InputError
                                    message={errors.privacy_acknowledged}
                                />
                            </section>

                            <Button
                                type="submit"
                                className="mt-2 w-full"
                                data-test="register-user-button"
                            >
                                {processing && <Spinner />}
                                Create account
                            </Button>
                        </div>

                        <div className="text-center text-sm text-muted-foreground">
                            Already have an account?{' '}
                            <TextLink href={login()} tabIndex={6}>
                                Log in
                            </TextLink>
                        </div>
                    </>
                )}
            </Form>
        </>
    );
}

Register.layout = {
    title: 'Create an account',
    description: 'Enter your details below to create your account',
};
