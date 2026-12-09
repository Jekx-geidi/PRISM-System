import { Form, Head } from '@inertiajs/react';
import ResidentController from '@/actions/App/Http/Controllers/Staff/ResidentController';
import Heading from '@/components/heading';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';

export default function ResidentCreate() {
    return (
        <>
            <Head title="New resident record" />
            <div className="mx-auto w-full max-w-xl p-4">
                <Heading
                    title="New resident record"
                    description="Use synthetic data only during the pilot."
                />
                <Form
                    {...ResidentController.store.form()}
                    disableWhileProcessing
                    className="grid gap-5"
                >
                    {({ processing, errors }) => (
                        <>
                            <div className="grid gap-2">
                                <Label htmlFor="given_name">Given name</Label>
                                <Input
                                    id="given_name"
                                    name="given_name"
                                    required
                                    autoComplete="off"
                                />
                                <InputError message={errors.given_name} />
                            </div>
                            <div className="grid gap-2">
                                <Label htmlFor="family_name">Family name</Label>
                                <Input
                                    id="family_name"
                                    name="family_name"
                                    required
                                    autoComplete="off"
                                />
                                <InputError message={errors.family_name} />
                            </div>
                            <div className="grid gap-2">
                                <Label htmlFor="birth_date">
                                    Birth date (optional)
                                </Label>
                                <Input
                                    id="birth_date"
                                    name="birth_date"
                                    type="date"
                                />
                                <InputError message={errors.birth_date} />
                            </div>
                            <div className="grid gap-2">
                                <Label htmlFor="household_reference">
                                    Household reference (optional)
                                </Label>
                                <Input
                                    id="household_reference"
                                    name="household_reference"
                                    placeholder="HH-XXXXXXXX"
                                    autoComplete="off"
                                />
                                <InputError
                                    message={errors.household_reference}
                                />
                            </div>
                            <Button type="submit" className="h-11">
                                {processing && <Spinner />}
                                Save record
                            </Button>
                        </>
                    )}
                </Form>
            </div>
        </>
    );
}
