@php $recovery = $errors->has('recovery_code'); @endphp
<x-layouts.auth title="Two-factor authentication" heading="Two-factor authentication" description="Enter the 6-digit code from your authenticator app.">
    <form method="POST" action="{{ route('two-factor.login.store') }}" class="grid gap-5">
        @csrf
        <div class="grid gap-2">
            <x-label for="code">Authentication code</x-label>
            <x-input name="code" inputmode="numeric" pattern="[0-9]*" maxlength="6" autocomplete="one-time-code" :autofocus="! $recovery" class="text-center text-xl tracking-[0.5em]" />
            <x-input-error for="code" />
        </div>
        <details @if ($recovery) open @endif class="rounded-xl border p-4 text-sm">
            <summary class="cursor-pointer font-medium">Lost your phone? Use a recovery code</summary>
            <div class="mt-4 grid gap-2">
                <x-label for="recovery_code">Recovery code</x-label>
                <x-input name="recovery_code" autocomplete="off" />
                <x-input-error for="recovery_code" />
            </div>
        </details>
        <x-button class="h-12 w-full text-base">Continue</x-button>
    </form>
</x-layouts.auth>
