import { Head, Link } from '@inertiajs/react';
import CertificateRequestController from '@/actions/App/Http/Controllers/CertificateRequestController';
import EmptyState from '@/components/empty-state';
import Heading from '@/components/heading';
import { Button } from '@/components/ui/button';

type Props = {
    certificateTypes: { id: string; name: string; requirements_text: string }[];
    canRequest: boolean;
};

export default function ServicesIndex({ certificateTypes, canRequest }: Props) {
    return (
        <>
            <Head title="Services" />
            <div className="mx-auto grid w-full max-w-xl gap-4 p-4">
                <Heading
                    title="Services"
                    description="Certificates you can request online."
                />

                {!canRequest && (
                    <p className="rounded-xl border border-amber-300 bg-amber-50 p-4 text-sm text-amber-900">
                        You can request certificates once the barangay has
                        verified your residency.
                    </p>
                )}

                {certificateTypes.length === 0 ? (
                    <EmptyState title="No certificates are available right now" />
                ) : (
                    <ul className="grid gap-3">
                        {certificateTypes.map((t) => (
                            <li
                                key={t.id}
                                className="grid gap-2 rounded-xl border p-4"
                            >
                                <h2 className="font-semibold">{t.name}</h2>
                                <p className="text-sm text-muted-foreground">
                                    Requirements: {t.requirements_text}
                                </p>
                                {canRequest && (
                                    <Button
                                        asChild
                                        variant="outline"
                                        className="h-11 justify-self-start"
                                    >
                                        <Link
                                            href={CertificateRequestController.create.url(
                                                {
                                                    query: { type: t.id },
                                                },
                                            )}
                                        >
                                            Request
                                            <span className="sr-only">
                                                {' '}
                                                {t.name}
                                            </span>
                                        </Link>
                                    </Button>
                                )}
                            </li>
                        ))}
                    </ul>
                )}
            </div>
        </>
    );
}
