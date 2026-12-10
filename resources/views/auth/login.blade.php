<x-layouts.auth title="Sign in" heading="Welcome back" description="Sign in to your PRISMS account.">
    <form method="POST" action="{{ route('login.store') }}" class="grid gap-5" data-validate novalidate>
        @csrf
        <div class="grid gap-2">
            <x-label for="email" required>Email address</x-label>
            <x-input name="email" type="email" required autofocus autocomplete="email" inputmode="email" placeholder="juan@example.com"
                     data-error-required="Enter your email address." data-error-type="Enter a valid email address, like juan@example.com." />
            <x-input-error for="email" />
        </div>

        <div class="grid gap-2">
            <div class="flex items-center justify-between gap-3">
                <x-label for="password" required>Password</x-label>
                @if ($canResetPassword)
                    <a href="{{ route('password.request') }}" class="text-sm font-semibold text-brand-green underline-offset-4 hover:underline dark:text-brand-lime">Forgot password?</a>
                @endif
            </div>
            <x-password-input name="password" required autocomplete="current-password" data-error-required="Enter your password." />
            <x-input-error for="password" />
        </div>

        <div class="flex min-h-11 items-center gap-3">
            <x-checkbox name="remember" />
            <x-label for="remember" class="font-normal">Keep me signed in on this device</x-label>
        </div>

        <x-button class="h-12 w-full rounded-[10px] bg-brand-green text-base font-semibold text-white hover:bg-brand-deep" data-test="login-button">Sign in</x-button>

        <p class="text-center text-sm text-[#64748B] dark:text-muted-foreground">
            New to PRISMS? <a href="{{ route('register') }}" class="font-semibold text-brand-green underline-offset-4 hover:underline dark:text-brand-lime">Create an account</a>
        </p>
    </form>
</x-layouts.auth>
