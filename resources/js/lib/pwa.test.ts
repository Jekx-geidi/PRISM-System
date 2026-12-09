import { afterEach, describe, expect, it, vi } from 'vite-plus/test';
import {
    captureInstallPrompt,
    installMode,
    promptInstall,
    resetInstallStateForTests,
} from './pwa';

function stubDisplay(
    standalone: boolean,
    userAgent = 'Mozilla/5.0 (Linux; Android 14)',
) {
    vi.stubGlobal(
        'matchMedia',
        (query: string) =>
            ({
                matches: standalone && query.includes('standalone'),
            }) as MediaQueryList,
    );
    vi.spyOn(navigator, 'userAgent', 'get').mockReturnValue(userAgent);
}

afterEach(() => {
    vi.unstubAllGlobals();
    vi.restoreAllMocks();
    resetInstallStateForTests();
});

describe('installMode', () => {
    it('is "installed" when running from the home screen', () => {
        stubDisplay(true);

        expect(installMode()).toBe('installed');
    });

    it('offers manual steps on iPhone Safari', () => {
        stubDisplay(
            false,
            'Mozilla/5.0 (iPhone; CPU iPhone OS 18_0 like Mac OS X)',
        );

        expect(installMode()).toBe('ios');
    });

    it('is unavailable until the browser offers an install prompt', () => {
        stubDisplay(false);

        expect(installMode()).toBe('unavailable');
    });

    it('becomes "prompt" once the browser fires beforeinstallprompt, and prompts on request', async () => {
        stubDisplay(false);
        captureInstallPrompt();
        const prompt = vi.fn(async () => undefined);
        const event = Object.assign(new Event('beforeinstallprompt'), {
            prompt,
            userChoice: Promise.resolve({ outcome: 'accepted' as const }),
        });

        window.dispatchEvent(event);

        expect(installMode()).toBe('prompt');
        await expect(promptInstall()).resolves.toBe(true);
        expect(prompt).toHaveBeenCalledOnce();
        expect(installMode()).toBe('unavailable');
    });
});
