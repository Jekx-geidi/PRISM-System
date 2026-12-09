@php
    $slides = [
        [
            'title' => 'Welcome to PRISM!',
            'text' => 'Barangay Paknaan services in your pocket. Request certificates without repeated trips to the hall.',
            'image' => '/images/onboarding-requests.svg',
        ],
        [
            'title' => 'Track every step',
            'text' => 'See where your request is and get notified the moment it moves forward.',
            'icon' => 'bell-ring',
        ],
        [
            'title' => 'Verified and private',
            'text' => 'Staff verify every resident, and your records stay with the barangay.',
            'icon' => 'shield-check',
        ],
    ];
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('partials.head', ['title' => 'Welcome', 'themeColor' => '#ffffff'])
</head>
<body class="bg-white font-sans text-neutral-900 antialiased">
    {{--
        Screen 1: splash. Pure CSS fade-out, so it never traps a user without JavaScript.
        Shown once per browser session; resources/js/modules/onboarding.js skips it afterwards.
    --}}
    <div data-splash aria-hidden="true"
         class="fixed inset-0 z-50 grid place-items-center bg-white motion-safe:animate-splash-out motion-reduce:hidden">
        <div class="flex items-center gap-3 motion-safe:animate-splash-logo">
            <x-brand-mark :size="64" />
            <span class="text-4xl font-extrabold tracking-tight text-brand-ink">PRISM</span>
        </div>
    </div>
    <script>
        try {
            if (sessionStorage.getItem('prism-splash-seen')) {
                document.querySelector('[data-splash]').remove();
            }
            sessionStorage.setItem('prism-splash-seen', '1');
        } catch (e) {}
    </script>

    {{-- Screen 2: onboarding. --}}
    <main id="main" class="mx-auto flex min-h-svh max-w-md flex-col px-6 pt-6 pb-8 standalone:pt-[calc(1.5rem+env(safe-area-inset-top))] standalone:pb-[calc(2rem+env(safe-area-inset-bottom))]">
        <header class="flex items-center gap-2">
            <x-brand-mark :size="32" />
            <span class="text-xl font-extrabold tracking-tight text-brand-ink">PRISM</span>
            <span class="ml-auto rounded-full px-3 py-1 text-xs font-medium text-neutral-600 ring-1 ring-neutral-200">Barangay Paknaan</span>
        </header>

        <section aria-roledescription="carousel" aria-label="About PRISM" class="mt-4 flex flex-1 flex-col" data-carousel>
            <div class="-mx-6 flex flex-1 snap-x snap-mandatory overflow-x-auto [scrollbar-width:none] [&::-webkit-scrollbar]:hidden" data-carousel-track tabindex="0">
                @foreach ($slides as $i => $slide)
                    <div role="group" aria-roledescription="slide" aria-label="{{ $i + 1 }} of {{ count($slides) }}"
                         class="flex w-full shrink-0 snap-center flex-col items-center px-6 text-center" data-carousel-slide>
                        <div class="grid w-full flex-1 place-items-center">
                            @isset($slide['image'])
                                <img src="{{ $slide['image'] }}" alt="" width="500" height="500" class="w-full max-w-80">
                            @else
                                <span class="grid size-48 place-items-center rounded-full bg-brand-green/10 text-brand-green">
                                    <span class="grid size-28 place-items-center rounded-full bg-brand-green text-white shadow-lg shadow-brand-green/30">
                                        <x-dynamic-component :component="'lucide-'.$slide['icon']" class="size-12" aria-hidden="true" />
                                    </span>
                                </span>
                            @endisset
                        </div>
                        @if ($i === 0)
                            <h1 class="mt-6 text-3xl font-bold tracking-tight">{{ $slide['title'] }}</h1>
                        @else
                            <h2 class="mt-6 text-3xl font-bold tracking-tight">{{ $slide['title'] }}</h2>
                        @endif
                        <p class="mt-3 max-w-xs text-neutral-500">{{ $slide['text'] }}</p>
                    </div>
                @endforeach
            </div>

            <div class="mt-6 flex justify-center gap-1.5" data-carousel-dots>
                @foreach ($slides as $i => $slide)
                    <button type="button" data-carousel-dot="{{ $i }}" aria-label="Show slide {{ $i + 1 }}" @if ($i === 0) aria-current="true" @endif
                            class="group grid h-6 place-items-center px-0.5 focus-visible:outline-2 focus-visible:outline-brand-green">
                        <span class="block h-1.5 w-1.5 rounded-full bg-neutral-300 transition-all group-aria-[current=true]:w-6 group-aria-[current=true]:bg-brand-ink"></span>
                    </button>
                @endforeach
            </div>
        </section>

        <div class="mt-8 grid gap-4">
            @auth
                <a href="{{ route('home.show') }}" class="tap inline-flex h-14 items-center justify-center rounded-full bg-brand-ink px-6 font-semibold text-white shadow-lg shadow-black/20 focus-visible:ring-2 focus-visible:ring-brand-green focus-visible:ring-offset-2 focus-visible:outline-none">Go to Home</a>
            @else
                <a href="{{ route('login') }}" class="tap inline-flex h-14 items-center justify-center rounded-full bg-brand-ink px-6 font-semibold text-white shadow-lg shadow-black/20 focus-visible:ring-2 focus-visible:ring-brand-green focus-visible:ring-offset-2 focus-visible:outline-none">Access your account</a>
                <p class="text-center text-sm text-neutral-600">
                    Don't have an account? <a href="{{ route('register') }}" class="font-semibold text-neutral-900 underline-offset-4 hover:underline">Create an account</a>
                </p>
            @endauth
            <x-install-button />
        </div>

        <footer class="mt-6 grid gap-1 text-center text-xs text-neutral-500">
            <p class="rounded-lg bg-amber-50 px-3 py-2 text-amber-900">Pilot system. Use test accounts only; do not enter real personal information.</p>
            <p>PRISM does not handle emergencies. Call the barangay hotline posted at the barangay hall.</p>
            <p><a href="https://storyset.com/" class="underline underline-offset-2" rel="noopener noreferrer">Illustration by Storyset</a></p>
        </footer>
    </main>
</body>
</html>
