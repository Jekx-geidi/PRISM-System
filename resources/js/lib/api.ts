/**
 * JSON client for the /api endpoints (decision 2). Same-origin session cookie plus Laravel's
 * XSRF-TOKEN cookie; errors follow the Backend.md contract {message, errors, correlation_id}.
 */
export class ApiError extends Error {
    constructor(
        message: string,
        public readonly status: number,
        public readonly correlationId: string | null,
        public readonly errors: Record<string, string[]> = {},
    ) {
        super(message);
        this.name = 'ApiError';
    }
}

function xsrfToken(): string | null {
    const match = document.cookie
        .split('; ')
        .find((part) => part.startsWith('XSRF-TOKEN='));

    return match ? decodeURIComponent(match.split('=')[1] ?? '') : null;
}

export async function apiJson<T>(
    url: string,
    options: { method?: 'GET' | 'POST'; body?: unknown } = {},
): Promise<T> {
    const headers = new Headers({
        Accept: 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
    });
    const token = xsrfToken();

    if (token) {
        headers.set('X-XSRF-TOKEN', token);
    }

    if (options.body !== undefined) {
        headers.set('Content-Type', 'application/json');
    }

    const response = await fetch(url, {
        method: options.method ?? 'GET',
        credentials: 'same-origin',
        headers,
        body:
            options.body === undefined
                ? undefined
                : JSON.stringify(options.body),
    });
    const data: unknown = await response.json().catch(() => null);

    if (!response.ok) {
        const body = (data ?? {}) as {
            message?: string;
            correlation_id?: string;
            errors?: Record<string, string[]>;
        };

        throw new ApiError(
            body.message ?? 'Something went wrong. Please try again.',
            response.status,
            body.correlation_id ?? null,
            body.errors ?? {},
        );
    }

    return data as T;
}
