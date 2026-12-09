import { router } from '@inertiajs/react';
import { LogOut } from 'lucide-react';
import { Button } from '@/components/ui/button';
import { clearAppCaches } from '@/lib/pwa';
import { logout } from '@/routes';

/**
 * Clears app caches, then logs out with a full-page form post: logout lands on the
 * Blade welcome page, which Inertia cannot render.
 */
export default function LogoutButton() {
    const signOut = async () => {
        await clearAppCaches();
        router.flushAll();
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = logout.url();
        const token = document.createElement('input');
        token.type = 'hidden';
        token.name = '_token';
        token.value =
            document
                .querySelector('meta[name="csrf-token"]')
                ?.getAttribute('content') ?? '';
        form.append(token);
        document.body.append(form);
        form.submit();
    };

    return (
        <Button
            type="button"
            variant="outline"
            className="h-12 w-full text-base text-red-700 hover:text-red-800 dark:text-red-400"
            onClick={() => void signOut()}
        >
            <LogOut aria-hidden="true" />
            Log out
        </Button>
    );
}
