<x-layouts.auth title="Reset password" heading="Reset password" description="Please enter your new password below.">
    <form method="POST" action="{{ route('password.update') }}" class="grid gap-5">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <div class="grid gap-2">
            <x-label for="email">Email</x-label>
            <x-input name="email" type="email" :value="$email" readonly autocomplete="email" />
            <x-input-error for="email" />
        </div>
        <div class="grid gap-2">
            <x-label for="password">Password</x-label>
            <x-password-input name="password" required autofocus autocomplete="new-password" passwordrules="{{ $passwordRules }}" />
            <x-input-error for="password" />
        </div>
        <div class="grid gap-2">
            <x-label for="password_confirmation">Confirm password</x-label>
            <x-password-input name="password_confirmation" required autocomplete="new-password" passwordrules="{{ $passwordRules }}" />
            <x-input-error for="password_confirmation" />
        </div>
        <x-button class="h-12 w-full text-base" data-test="reset-password-button">Reset password</x-button>
    </form>
</x-layouts.auth>
