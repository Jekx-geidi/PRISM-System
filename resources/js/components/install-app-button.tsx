import { Download, Share, SquarePlus } from 'lucide-react';
import { useState, useSyncExternalStore } from 'react';
import { installMode, promptInstall, subscribeInstall } from '@/lib/pwa';
import { cn } from '@/lib/utils';

/**
 * "Install app" for the PWA (Frontend.md). Android/desktop Chromium: native prompt.
 * iPhone/iPad Safari: Add to Home Screen steps. Hidden once installed or unsupported.
 */
export default function InstallAppButton({
    tone = 'light',
    className,
}: {
    tone?: 'light' | 'dark';
    className?: string;
}) {
    const mode = useSyncExternalStore(
        subscribeInstall,
        installMode,
        () => 'unavailable' as const,
    );
    const [showSteps, setShowSteps] = useState(false);

    if (mode === 'installed' || mode === 'unavailable') {
        return null;
    }

    const button = cn(
        'inline-flex h-12 w-full tap items-center justify-center gap-2 rounded-xl px-4 font-semibold focus-visible:ring-2 focus-visible:outline-none',
        tone === 'dark'
            ? 'bg-white/10 text-white ring-1 ring-white/20 hover:bg-white/15 focus-visible:ring-white'
            : 'border bg-card hover:bg-accent focus-visible:ring-ring',
    );

    if (mode === 'prompt') {
        return (
            <button
                type="button"
                className={cn(button, className)}
                onClick={() => void promptInstall()}
            >
                <Download aria-hidden="true" className="size-5" />
                Install app
            </button>
        );
    }

    return (
        <div className={cn('grid gap-2', className)}>
            <button
                type="button"
                className={button}
                aria-expanded={showSteps}
                aria-controls="ios-install-steps"
                onClick={() => setShowSteps((v) => !v)}
            >
                <Download aria-hidden="true" className="size-5" />
                Install app
            </button>
            {showSteps && (
                <ol
                    id="ios-install-steps"
                    className={cn(
                        'grid gap-2 rounded-xl p-4 text-sm',
                        tone === 'dark'
                            ? 'bg-white/5 text-white/90'
                            : 'bg-accent text-accent-foreground',
                    )}
                >
                    <li className="flex items-center gap-2">
                        1. Tap <Share aria-label="Share" className="size-4" />{' '}
                        Share in Safari.
                    </li>
                    <li className="flex items-center gap-2">
                        2. Choose{' '}
                        <SquarePlus aria-hidden="true" className="size-4" /> Add
                        to Home Screen.
                    </li>
                    <li>3. Open PRISM from your home screen.</li>
                </ol>
            )}
        </div>
    );
}
