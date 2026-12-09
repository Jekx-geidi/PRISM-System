<x-layouts.auth title="Forgot password" heading="Forgot password" description="Enter your email to receive a password reset link.">
    <form method="POST" action="{{ route('password.email') }}" class="grid gap-5">
        @csrf
        <div class="grid gap-2">
            <x-label for="email">Email address</x-label>
            <x-input name="email" type="email" required autofocus autocomplete="email" inputmode="email" placeholder="juan@example.com" />
            <x-input-error for="email" />
        </div>
        <x-button class="h-12 w-full text-base" data-test="email-password-reset-link-button">Email password reset link</x-button>
        <p class="text-center text-sm text-muted-foreground">Or, return to <x-text-link href="{{ route('login') }}">log in</x-text-link></p>
    </form>
</x-layouts.auth>
