<x-layouts.auth title="Email verification" heading="Email verification" description="Please verify your email address by clicking on the link we just emailed to you.">
    @if (session('status') === 'verification-link-sent')
        <p role="status" class="text-sm font-medium text-green-700 dark:text-green-400">A new verification link has been sent to the email address you provided during registration.</p>
    @endif
    <form method="POST" action="{{ route('verification.send') }}" class="grid gap-4">
        @csrf
        <x-button variant="secondary" class="h-12 w-full text-base">Resend verification email</x-button>
    </form>
    <form method="POST" action="{{ route('logout') }}" data-logout class="text-center">
        @csrf
        <button type="submit" class="text-sm font-medium underline underline-offset-4">Log out</button>
    </form>
</x-layouts.auth>
