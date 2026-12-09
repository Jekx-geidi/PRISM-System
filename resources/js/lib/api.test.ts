import { afterEach, describe, expect, it, vi } from 'vite-plus/test';
import { ApiError, apiJson } from './api';

afterEach(() => {
    vi.unstubAllGlobals();
    document.cookie = 'XSRF-TOKEN=; expires=Thu, 01 Jan 1970 00:00:00 GMT';
});

function stubFetch(status: number, body: unknown) {
    const fetchMock = vi.fn(
        async () =>
            new Response(JSON.stringify(body), {
                status,
                headers: { 'Content-Type': 'application/json' },
            }),
    );
    vi.stubGlobal('fetch', fetchMock);

    return fetchMock;
}

describe('apiJson', () => {
    it('sends same-origin JSON requests with the XSRF token', async () => {
        document.cookie = 'XSRF-TOKEN=abc%3D';
        const fetchMock = stubFetch(200, { unread: 0 });

        await expect(apiJson('/api/x', { method: 'POST' })).resolves.toEqual({
            unread: 0,
        });

        const [, init] = fetchMock.mock.calls[0] as unknown as [
            string,
            RequestInit,
        ];
        const headers = new Headers(init.headers);
        expect(init.credentials).toBe('same-origin');
        expect(headers.get('X-XSRF-TOKEN')).toBe('abc=');
        expect(headers.get('Accept')).toBe('application/json');
    });

    it('raises ApiError with the server message and correlation id', async () => {
        stubFetch(404, { message: 'Not Found.', correlation_id: 'c-1' });

        const error = await apiJson('/api/x').catch((e: unknown) => e);

        expect(error).toBeInstanceOf(ApiError);
        expect(error).toMatchObject({
            status: 404,
            message: 'Not Found.',
            correlationId: 'c-1',
        });
    });
});
