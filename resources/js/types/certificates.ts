import type { TimelineEntry } from '@/components/request-timeline';

export type CertificateRequestDetail = {
    id: string;
    reference: string;
    type: string;
    requirements: string;
    purpose: string;
    status: string;
    reason: string | null;
    version: number;
    created_at: string | null;
    certificate: {
        serial: string;
        issued_at: string;
        revoked_at: string | null;
    } | null;
};

export type CertificateDetailProps = {
    request: CertificateRequestDetail;
    timeline: TimelineEntry[];
};
