@php
    // Open the first step that has a server error, so a failed submit lands where the fix is.
    $step = match (true) {
        $errors->hasAny(['given_name', 'family_name']) => 1,
        $errors->hasAny(['sitio', 'block', 'address_detail']) => 2,
        $errors->any() => 3,
        default => 1,
    };
    $steps = [1 => 'Personal', 2 => 'Residency', 3 => 'Account'];
    $primary = 'h-12 rounded-[10px] bg-brand-green text-base font-semibold text-white hover:bg-brand-green/90';
    $secondary = 'h-12 rounded-[10px] text-base font-semibold';
@endphp
<x-layouts.auth title="Create an account" heading="Create your account" description="For residents of Barangay Paknaan.">
    {{--
        One form, three steps. Without JavaScript every step is visible and the form posts once;
        with JavaScript (resources/js/modules/stepper.js) one step shows at a time and entries are kept.
    --}}
    <form method="POST" action="{{ route('register.store') }}" class="grid gap-4 sm:gap-6" data-stepper data-step="{{ $step }}" data-validate novalidate>
        @csrf

        <ol class="flex items-start" aria-label="Registration progress">
            @foreach ($steps as $number => $label)
                <li class="group flex flex-1 items-start last:flex-none" data-stepper-dot="{{ $number }}" data-state="{{ $number === 1 ? 'current' : 'upcoming' }}">
                    <span class="grid justify-items-center gap-1.5">
                        <span class="grid size-9 place-items-center rounded-full border-2 text-sm font-bold transition-colors
                                     group-data-[state=upcoming]:border-slate-200 group-data-[state=upcoming]:text-[#64748B]
                                     group-data-[state=current]:border-brand-green group-data-[state=current]:bg-brand-green group-data-[state=current]:text-white
                                     group-data-[state=complete]:border-brand-green group-data-[state=complete]:bg-[#F2F7FE] group-data-[state=complete]:text-brand-green
                                     dark:group-data-[state=upcoming]:border-white/15 dark:group-data-[state=complete]:bg-accent dark:group-data-[state=complete]:text-brand-lime">
                            <span class="group-data-[state=complete]:hidden">{{ $number }}</span>
                            <x-lucide-check class="hidden size-4 group-data-[state=complete]:block" aria-hidden="true" />
                        </span>
                        <span class="text-xs font-semibold text-[#64748B] group-data-[state=current]:text-[#111827] dark:group-data-[state=current]:text-foreground">{{ $label }}</span>
                        <span class="sr-only" data-step-status>{{ $number === 1 ? '(current step)' : '' }}</span>
                    </span>
                    @unless ($loop->last)
                        <span aria-hidden="true" class="mx-2 mt-[1.05rem] h-0.5 flex-1 rounded-full bg-slate-200 transition-colors group-data-[state=complete]:bg-brand-green dark:bg-white/15"></span>
                    @endunless
                </li>
            @endforeach
        </ol>

        <fieldset class="grid gap-3 sm:gap-4" data-step-panel="1">
            <legend class="mb-0 text-lg font-bold sm:mb-1">Personal information</legend>
            <div class="grid gap-1.5 sm:gap-2">
                <x-label for="given_name" required>Given name</x-label>
                <x-input name="given_name" required maxlength="100" autocomplete="given-name" autocapitalize="words" placeholder="e.g. Juan" autofocus
                         data-error-required="Enter your given name." />
                <x-input-error for="given_name" />
            </div>
            <div class="grid gap-1.5 sm:gap-2">
                <x-label for="family_name" required>Family name</x-label>
                <x-input name="family_name" required maxlength="100" autocomplete="family-name" autocapitalize="words" placeholder="e.g. Dela Cruz"
                         data-error-required="Enter your family name." />
                <x-input-error for="family_name" />
            </div>
            <x-button type="button" class="{{ $primary }} w-full" data-step-next hidden>Continue</x-button>
        </fieldset>

        <fieldset class="grid gap-4" data-step-panel="2">
            <legend class="mb-1 text-lg font-bold">Residency information</legend>
            <div class="grid gap-2">
                <x-label for="sitio" required>Zone (sitio)</x-label>
                <select id="sitio" name="sitio" required data-error-required="Choose the zone where you live."
                        @if ($errors->has('sitio')) aria-invalid="true" aria-describedby="sitio-error" @endif
                        class="h-12 w-full rounded-[10px] border border-input bg-transparent px-3.5 text-base shadow-xs outline-none focus-visible:border-brand-green focus-visible:ring-[3px] focus-visible:ring-brand-green/20 aria-invalid:border-red-600 dark:bg-background">
                    <option value="">Choose your zone</option>
                    @foreach ($sitios as $sitio)
                        <option value="{{ $sitio }}" @selected(old('sitio') === $sitio)>{{ $sitio }}</option>
                    @endforeach
                </select>
                <x-input-error for="sitio" />
            </div>
            <div class="grid gap-2">
                <x-label for="block">Block <span class="font-normal text-[#64748B] dark:text-muted-foreground">(optional)</span></x-label>
                <x-input name="block" maxlength="30" autocomplete="off" placeholder="e.g. Block 4" />
                <x-input-error for="block" />
            </div>
            <div class="grid gap-2">
                <x-label for="address_detail" required>House number, street or landmark</x-label>
                <x-input name="address_detail" required maxlength="255" autocomplete="street-address" placeholder="e.g. Lot 12, near the chapel"
                         hint="address_detail-hint" data-error-required="Enter your house number, street or a nearby landmark." />
                <p id="address_detail-hint" class="text-sm text-[#64748B] dark:text-muted-foreground">Helps barangay staff find and verify your home.</p>
                <x-input-error for="address_detail" />
            </div>
            <div class="grid grid-cols-2 gap-3" data-step-nav hidden>
                <x-button type="button" variant="outline" class="{{ $secondary }}" data-step-back>Back</x-button>
                <x-button type="button" class="{{ $primary }}" data-step-next>Continue</x-button>
            </div>
        </fieldset>

        <fieldset class="grid gap-4" data-step-panel="3">
            <legend class="mb-1 text-lg font-bold">Account setup</legend>
            <div class="grid gap-2">
                <x-label for="email" required>Email address</x-label>
                <x-input name="email" type="email" required autocomplete="email" inputmode="email" placeholder="juan@example.com"
                         data-error-required="Enter your email address." data-error-type="Enter a valid email address, like juan@example.com." />
                <x-input-error for="email" />
            </div>
            <div class="grid gap-2">
                <x-label for="password" required>Password</x-label>
                <x-password-input name="password" required autocomplete="new-password" passwordrules="{{ $passwordRules }}"
                                  data-error-required="Create a password." />
                <x-input-error for="password" />
            </div>
            <div class="grid gap-2">
                <x-label for="password_confirmation" required>Confirm password</x-label>
                <x-password-input name="password_confirmation" required autocomplete="new-password" passwordrules="{{ $passwordRules }}"
                                  data-match="password" data-error-required="Type your password again." data-error-match="The passwords do not match." />
                <x-input-error for="password_confirmation" />
            </div>

            <section aria-labelledby="verify-heading" class="flex gap-3 rounded-[10px] bg-[#F2F7FE] p-3.5 text-sm dark:bg-accent">
                <x-lucide-badge-check class="mt-0.5 size-5 shrink-0 text-brand-green" aria-hidden="true" />
                <div>
                    <h2 id="verify-heading" class="font-semibold">Residency verification</h2>
                    <p class="text-[#64748B] dark:text-muted-foreground">After you register, authorized barangay staff will verify your residency. Some services stay locked until you are verified.</p>
                </div>
            </section>

            <div class="grid gap-2 rounded-[10px] border p-3.5 text-sm">
                <p><span class="font-semibold">Privacy notice (draft, pending approval).</span>
                    <span class="text-[#64748B] dark:text-muted-foreground">Barangay staff use your name, address and contact details to verify residency and handle your transactions. This pilot uses synthetic accounts only.</span></p>
                <div class="flex min-h-11 items-start gap-3">
                    <x-checkbox name="privacy_acknowledged" required class="mt-0.5" data-error-required="Please confirm you have read the privacy notice." />
                    <x-label for="privacy_acknowledged" required class="font-normal leading-snug">I have read the privacy notice</x-label>
                </div>
                <x-input-error for="privacy_acknowledged" />
            </div>

            <div class="flex gap-3">
                <x-button type="button" variant="outline" class="{{ $secondary }} flex-1" data-step-back hidden>Back</x-button>
                <x-button class="{{ $primary }} flex-1" data-test="register-user-button">Create account</x-button>
            </div>
        </fieldset>

        <p class="text-center text-sm text-[#64748B] dark:text-muted-foreground">
            Already have an account? <a href="{{ route('login') }}" class="font-semibold text-brand-green underline-offset-4 hover:underline">Sign in</a>
        </p>
    </form>
</x-layouts.auth>
