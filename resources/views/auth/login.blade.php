<x-layouts.auth title="Log in" heading="Welcome back" description="Log in to request certificates and track your requests.">
    <form method="POST" action="{{ route('login.store') }}" class="grid gap-5">
        @csrf
        <div class="grid gap-2">
            <x-label for="email">Email address</x-label>
            <x-input name="email" type="email" required autofocus autocomplete="email" inputmode="email" placeholder="juan@example.com" />
            <x-input-error for="email" />
        </div>

        <div class="grid gap-2">
            <div class="flex items-center">
                <x-label for="password">Password</x-label>
                @if ($canResetPassword)
                    <x-text-link href="{{ route('password.request') }}" class="ml-auto text-sm">Forgot password?</x-text-link>
                @endif
            </div>
            <x-password-input name="password" required autocomplete="current-password" />
            <x-input-error for="password" />
        </div>

        <div class="flex min-h-11 items-center gap-3">
            <x-checkbox name="remember" />
            <x-label for="remember">Keep me logged in on this device</x-label>
        </div>

        <x-button class="h-12 w-full text-base" data-test="login-button">Log in</x-button>

        <p class="text-center text-sm text-muted-foreground">
            New to PRISM? <x-text-link href="{{ route('register') }}">Create an account</x-text-link>
        </p>
    </form>
</x-layouts.auth>
