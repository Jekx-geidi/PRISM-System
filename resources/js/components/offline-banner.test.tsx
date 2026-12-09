import { act, cleanup, render, screen } from '@testing-library/react';
import { afterEach, describe, expect, it, vi } from 'vite-plus/test';
import OfflineBanner from './offline-banner';

function setOnline(value: boolean) {
    Object.defineProperty(navigator, 'onLine', {
        configurable: true,
        get: () => value,
    });
    window.dispatchEvent(new Event(value ? 'online' : 'offline'));
}

afterEach(() => {
    cleanup();
    setOnline(true);
});

describe('OfflineBanner', () => {
    it('renders nothing while online', () => {
        setOnline(true);
        render(<OfflineBanner />);

        expect(screen.queryByRole('status')).toBeNull();
    });

    it('announces the offline state', () => {
        setOnline(true);
        render(<OfflineBanner />);

        act(() => setOnline(false));

        expect(screen.getByRole('status').textContent).toContain(
            'You are offline',
        );
    });

    it('blocks form submissions while offline and allows them again online', () => {
        const onSubmit = vi.fn((event: SubmitEvent) => event.preventDefault());
        setOnline(true);
        render(
            <>
                <OfflineBanner />
                <form>
                    <button type="submit">Send</button>
                </form>
            </>,
        );
        document.querySelector('form')!.addEventListener('submit', onSubmit);

        act(() => setOnline(false));
        screen.getByRole('button', { name: 'Send' }).click();
        expect(onSubmit).not.toHaveBeenCalled();

        act(() => setOnline(true));
        screen.getByRole('button', { name: 'Send' }).click();
        expect(onSubmit).toHaveBeenCalledTimes(1);
    });
});
