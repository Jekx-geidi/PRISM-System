import { useCallback, useState } from 'react';

/**
 * Backend.md: create and transition mutations send an Idempotency-Key so a double tap or a
 * retried request on a slow connection does not act twice. Rotate the key after success.
 */
export function useIdempotencyKey(): {
    headers: Record<string, string>;
    rotate: () => void;
} {
    const [key, setKey] = useState(() => crypto.randomUUID());
    const rotate = useCallback(() => setKey(crypto.randomUUID()), []);

    return { headers: { 'Idempotency-Key': key }, rotate };
}
