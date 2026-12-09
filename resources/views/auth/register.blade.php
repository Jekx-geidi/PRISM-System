@php
    // Open the first step that has an error, so a failed submit lands where the fix is.
    $step = match (true) {
        $errors->hasAny(['given_name', 'family_name']) => 1,
        $errors->hasAny(['sitio', 'block', 'address_detail']) => 2,
        $errors->any() => 3,
        default => 1,
    };
    $steps = [1 => 'Your name', 2 => 'Where you live', 3 => 'Your account'];
@endphp
<x-layouts.auth title="Register" heading="Create your account" description="For residents of Barangay Paknaan.">
    <p class="flex gap-3 rounded-xl bg-accent p-3 text-sm text-accent-foreground">
        <x-lucide-badge-check class="mt-0.5 size-5 shrink-0" aria-hidden="true" />
        After you sign up, barangay staff verify your residency. You can request certificates once you are verified.
    </p>

    {{--
        Three steps on one form. Without JavaScript every step is visible and the form posts once;
        with JavaScript (resources/js/modules/stepper.js) one step shows at a time.
    --}}
    <form method="POST" action="{{ route('register.store') }}" class="grid gap-6" data-stepper data-step="{{ $step }}" novalidate>
        @csrf

        <ol class="grid grid-cols-3 gap-2" aria-label="Registration steps" data-stepper-progress>
            @foreach ($steps as $number => $label)
                <li class="grid gap-1.5 text-xs font-medium text-muted-foreground" data-stepper-dot="{{ $number }}">
                    <span class="h-1.5 rounded-full bg-muted transition-colors"></span>
                    <span>{{ $number }}. {{ $label }}</span>
                </li>
            @endforeach
        </ol>

        <fieldset class="grid gap-4" data-step-panel="1">
            <legend class="mb-3 text-sm font-semibold tracking-wide text-muted-foreground uppercase">Your name</legend>
            <div class="grid gap-2">
                <x-label for="given_name">Given name</x-label>
                <x-input name="given_name" required autocomplete="given-name" autofocus />
                <x-input-error for="given_name" />
            </div>
            <div class="grid gap-2">
                <x-label for="family_name">Family name</x-label>
                <x-input name="family_name" required autocomplete="family-name" />
                <x-input-error for="family_name" />
            </div>
            <x-button type="button" class="h-12 w-full text-base" data-step-next hidden>Next</x-button>
        </fieldset>

        <fieldset class="grid gap-4" data-step-panel="2">
            <legend class="mb-3 text-sm font-semibold tracking-wide text-muted-foreground uppercase">Where you live in Barangay Paknaan</legend>
            <div class="grid gap-2">
                <x-label for="sitio">Sitio</x-label>
                <select id="sitio" name="sitio" required
                        @if ($errors->has('sitio')) aria-invalid="true" aria-describedby="sitio-error" @endif
                        class="h-12 w-full rounded-md border border-input bg-background px-3 text-base shadow-xs outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 aria-invalid:border-destructive">
                    <option value="">Choose your sitio</option>
                    @foreach ($sitios as $sitio)
                        <option value="{{ $sitio }}" @selected(old('sitio') === $sitio)>{{ $sitio }}</option>
                    @endforeach
                </select>
                <x-input-error for="sitio" />
            </div>
            <div class="grid gap-2">
                <x-label for="block">Block <span class="font-normal text-muted-foreground">(if any)</span></x-label>
                <x-input name="block" maxlength="30" autocomplete="off" placeholder="e.g. Block 4" />
                <x-input-error for="block" />
            </div>
            <div class="grid gap-2">
                <x-label for="address_detail">House number, street or landmark</x-label>
                <x-input name="address_detail" required maxlength="255" autocomplete="street-address" placeholder="e.g. Lot 12, near the chapel" aria-describedby="address_detail-hint" />
                <p id="address_detail-hint" class="text-sm text-muted-foreground">Helps staff find and verify your home.</p>
                <x-input-error for="address_detail" />
            </div>
            <div class="grid grid-cols-2 gap-3" data-step-nav hidden>
                <x-button type="button" variant="outline" class="h-12 text-base" data-step-back>Back</x-button>
                <x-button type="button" class="h-12 text-base" data-step-next>Next</x-button>
            </div>
        </fieldset>

        <fieldset class="grid gap-4" data-step-panel="3">
            <legend class="mb-3 text-sm font-semibold tracking-wide text-muted-foreground uppercase">Your account</legend>
            <div class="grid gap-2">
                <x-label for="email">Email address</x-label>
                <x-input name="email" type="email" required autocomplete="email" inputmode="email" placeholder="juan@example.com" />
                <x-input-error for="email" />
            </div>
            <div class="grid gap-2">
                <x-label for="password">Password</x-label>
                <x-password-input name="password" required autocomplete="new-password" passwordrules="{{ $passwordRules }}" />
                <x-input-error for="password" />
            </div>
            <div class="grid gap-2">
                <x-label for="password_confirmation">Confirm password</x-label>
                <x-password-input name="password_confirmation" required autocomplete="new-password" passwordrules="{{ $passwordRules }}" />
                <x-input-error for="password_confirmation" />
            </div>

            <section aria-labelledby="privacy-heading" class="grid gap-3 rounded-xl border p-4 text-sm">
                <h2 id="privacy-heading" class="font-semibold">Privacy notice (DRAFT — pending approval)</h2>
                <p class="text-muted-foreground">
                    Barangay Paknaan staff will use your name, address and contact details to verify residency and process
                    your requests. The approved notice, retention periods and your data rights will be published here before
                    real data is collected. This pilot uses synthetic accounts only.
                </p>
                <div class="flex min-h-11 items-start gap-3">
                    <x-checkbox name="privacy_acknowledged" required class="mt-0.5" />
                    <x-label for="privacy_acknowledged">I have read the privacy notice</x-label>
                </div>
                <x-input-error for="privacy_acknowledged" />
            </section>

            <div class="grid gap-3" data-step-final>
                <x-button type="button" variant="outline" class="h-12 text-base" data-step-back hidden>Back</x-button>
                <x-button class="h-12 w-full text-base" data-test="register-user-button">Create account</x-button>
            </div>
        </fieldset>

        <p class="text-center text-sm text-muted-foreground">
            Already have an account? <x-text-link href="{{ route('login') }}">Log in</x-text-link>
        </p>
    </form>
</x-layouts.auth>
