import { cleanup, render, screen } from '@testing-library/react';
import axe from 'axe-core';
import { afterEach, describe, expect, it } from 'vite-plus/test';
import type { CertificateRequestDetail } from '@/types/certificates';
import CertificateDownload from './certificate-download';

afterEach(cleanup);

function request(
    certificate: CertificateRequestDetail['certificate'],
): CertificateRequestDetail {
    return {
        id: 'req-1',
        reference: 'CRQ-TEST',
        type: 'Demo certificate',
        requirements: 'Valid ID',
        purpose: 'Testing',
        status: certificate?.revoked_at ? 'revoked' : 'issued',
        reason: null,
        version: 3,
        created_at: '2026-12-01T00:00:00Z',
        certificate,
    };
}

describe('CertificateDownload', () => {
    it('links to the private download for an issued certificate', () => {
        render(
            <CertificateDownload
                request={request({
                    serial: 'CERT-ABC',
                    issued_at: '2026-12-02T00:00:00Z',
                    revoked_at: null,
                })}
            />,
        );

        const link = screen.getByRole('link', { name: 'Download PDF' });
        expect(link.getAttribute('href')).toBe('/certificates/req-1/download');
    });

    it('offers no download once revoked', () => {
        render(
            <CertificateDownload
                request={request({
                    serial: 'CERT-ABC',
                    issued_at: '2026-12-02T00:00:00Z',
                    revoked_at: '2026-12-03T00:00:00Z',
                })}
            />,
        );

        expect(screen.queryByRole('link')).toBeNull();
        expect(screen.getByText(/no longer valid/)).toBeTruthy();
    });

    it('renders nothing before issue', () => {
        const { container } = render(
            <CertificateDownload request={request(null)} />,
        );

        expect(container.innerHTML).toBe('');
    });

    it('has no axe accessibility violations', async () => {
        const { container } = render(
            <CertificateDownload
                request={request({
                    serial: 'CERT-ABC',
                    issued_at: '2026-12-02T00:00:00Z',
                    revoked_at: null,
                })}
            />,
        );

        expect((await axe.run(container)).violations).toEqual([]);
    });
});
