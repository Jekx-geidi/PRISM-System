<x-layouts.auth title="Confirm password" heading="Confirm password" description="This is a secure area of the application. Please confirm your password before continuing.">
    <form method="POST" action="{{ route('password.confirm.store') }}" class="grid gap-5">
        @csrf
        <div class="grid gap-2">
            <x-label for="password">Password</x-label>
            <x-password-input name="password" required autofocus autocomplete="current-password" />
            <x-input-error for="password" />
        </div>
        <x-button class="h-12 w-full text-base" data-test="confirm-password-button">Confirm password</x-button>
    </form>
</x-layouts.auth>
