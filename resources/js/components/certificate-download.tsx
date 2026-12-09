import { Download } from 'lucide-react';
import CertificateDownloadController from '@/actions/App/Http/Controllers/CertificateDownloadController';
import { formatDate } from '@/lib/datetime';
import type { CertificateRequestDetail } from '@/types/certificates';

/**
 * Issued certificate summary. Plain link (not Inertia) so the browser handles the PDF download.
 */
export default function CertificateDownload({
    request,
}: {
    request: CertificateRequestDetail;
}) {
    const certificate = request.certificate;

    if (!certificate) {
        return null;
    }

    if (certificate.revoked_at) {
        return (
            <p className="rounded-xl border border-red-300 bg-red-50 p-4 text-sm text-red-900">
                Certificate {certificate.serial} was revoked on{' '}
                {formatDate(certificate.revoked_at)} and is no longer valid.
            </p>
        );
    }

    return (
        <section className="grid gap-2 rounded-xl border border-emerald-300 bg-emerald-50 p-4 text-emerald-950">
            <p className="text-sm">
                Certificate {certificate.serial}, issued{' '}
                {formatDate(certificate.issued_at)}.
            </p>
            <a
                href={CertificateDownloadController.show.url(request.id)}
                className="inline-flex h-11 items-center gap-2 justify-self-start rounded-md bg-primary px-4 font-medium text-primary-foreground focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:outline-none"
            >
                <Download aria-hidden="true" className="size-4" />
                Download PDF
            </a>
        </section>
    );
}
