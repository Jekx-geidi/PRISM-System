<x-public-layout>
    @php
        $services = [
            ['file-plus-2', 'Barangay Clearance'], ['house', 'Certificate of Residency'],
            ['hand-heart', 'Certificate of Indigency'], ['id-card', 'Barangay ID'],
            ['store', 'Business Clearance'], ['briefcase-business', 'First-Time Jobseeker'],
            ['shield-alert', 'Blotter Appointment'], ['grid-2x2', 'More Services'],
        ];
        $features = [
            ['calendar-check', 'Book a Service', 'Choose a barangay service, select an available schedule, and visit the barangay hall at your confirmed time.'],
            ['megaphone', 'Report a Concern', 'Connect with the barangay committee responsible for community concerns.'],
            ['shield', 'Barangay Blotter', 'Schedule a confidential appointment for formal incident recording by authorized staff.'],
            ['newspaper', 'Stay Informed', 'Receive official announcements, community activities, public advisories, and project updates.'],
        ];
        $steps = [
            ['user-round-plus', 'Create an Account', 'Register and complete the required resident verification process.'],
            ['grid-2x2', 'Choose a Service', 'Book an appointment or submit a community concern.'],
            ['circle-check', 'Stay Updated', 'Receive notifications and track the progress of your transactions.'],
        ];
    @endphp

    <main id="main">
        <div class="bg-brand-deep text-white">
            <div class="mx-auto flex h-9 max-w-7xl items-center justify-between px-4 text-xs sm:px-6 lg:px-8">
                <span class="inline-flex items-center gap-1.5"><x-lucide-map-pin class="size-3.5" aria-hidden="true" /> Barangay Paknaan, Mandaue City, Cebu</span>
                <span>English · Bisaya</span>
            </div>
        </div>

        <header class="sticky top-0 z-40 border-b border-slate-200 bg-white/95 backdrop-blur dark:border-white/10 dark:bg-[#080f2e]/95">
            <div class="mx-auto flex min-h-18 max-w-7xl items-center gap-4 px-4 py-3 sm:px-6 lg:px-8">
                <a href="#home" class="flex items-center gap-2.5 rounded-lg focus-visible:ring-2 focus-visible:ring-brand-green focus-visible:outline-none">
                    <span class="grid gap-0.5"><img src="/images/prism-wordmark-logo.png" alt="PRISM" class="h-9 w-auto"><span class="text-[11px] font-medium text-slate-500 uppercase dark:text-slate-400">Barangay Paknaan</span></span>
                </a>
                <nav aria-label="Primary navigation" class="ml-auto hidden items-center gap-5 text-sm font-medium lg:flex">
                    <a href="#home" class="hover:text-brand-green">Home</a><a href="#services" class="hover:text-brand-green">Services</a><a href="#how-it-works" class="hover:text-brand-green">How It Works</a><a href="#announcements" class="hover:text-brand-green">Announcements</a><a href="#about" class="hover:text-brand-green">About</a>
                </nav>
                @auth
                    <a href="{{ route('home.show') }}" class="ml-auto inline-flex min-h-11 items-center rounded-lg bg-brand-green px-4 text-sm font-semibold text-white hover:bg-brand-deep lg:ml-2">Go to Home</a>
                @else
                    <a href="{{ route('login') }}" class="ml-auto inline-flex min-h-11 items-center px-3 text-sm font-semibold text-slate-700 hover:text-brand-green dark:text-slate-200 lg:ml-2">Sign In</a>
                    <a href="{{ route('register') }}" class="hidden min-h-11 items-center rounded-lg bg-brand-green px-4 text-sm font-semibold text-white hover:bg-brand-deep focus-visible:ring-2 focus-visible:ring-brand-green focus-visible:ring-offset-2 focus-visible:outline-none sm:inline-flex">Get Started <x-lucide-arrow-right class="ml-2 size-4" aria-hidden="true" /></a>
                @endauth
                <button type="button" data-theme-toggle class="grid size-11 place-items-center rounded-lg text-slate-700 hover:bg-brand-sky/10 focus-visible:ring-2 focus-visible:ring-brand-green focus-visible:outline-none dark:text-slate-100 dark:hover:bg-white/10" aria-label="Switch to dark mode">
                    <x-lucide-sun data-theme-icon="sun" class="size-5 dark:hidden" aria-hidden="true" />
                    <x-lucide-moon data-theme-icon="moon" class="hidden size-5 dark:block" aria-hidden="true" />
                </button>
                <details class="relative lg:hidden">
                    <summary class="grid size-11 cursor-pointer place-items-center rounded-lg border border-slate-200 dark:border-white/15"><span class="sr-only">Open navigation</span><x-lucide-menu class="size-5" aria-hidden="true" /></summary>
                    <nav aria-label="Mobile navigation" class="absolute right-0 mt-2 grid w-56 gap-1 rounded-xl border border-slate-200 bg-white p-2 shadow-lg dark:border-white/10 dark:bg-[#111a3d]"><a href="#services" class="rounded-lg px-3 py-2 hover:bg-brand-sky/10 dark:hover:bg-white/10">Services</a><a href="#how-it-works" class="rounded-lg px-3 py-2 hover:bg-brand-sky/10 dark:hover:bg-white/10">How It Works</a><a href="#announcements" class="rounded-lg px-3 py-2 hover:bg-brand-sky/10 dark:hover:bg-white/10">Announcements</a><a href="#about" class="rounded-lg px-3 py-2 hover:bg-brand-sky/10 dark:hover:bg-white/10">About</a><a href="{{ route('register') }}" class="mt-1 rounded-lg bg-brand-green px-3 py-2 text-center font-semibold text-white hover:bg-brand-deep">Create an account</a></nav>
                </details>
            </div>
        </header>

        <section id="home" class="relative isolate overflow-hidden bg-brand-ink text-white">
            <img src="/images/barangay-hall.jpg" alt="" aria-hidden="true" class="absolute inset-0 -z-20 size-full object-cover opacity-35 dark:opacity-25">
            <div aria-hidden="true" class="absolute inset-0 -z-10 bg-gradient-to-r from-brand-ink via-brand-ink/90 to-brand-deep/55 dark:from-[#070d26] dark:via-[#070d26]/92 dark:to-[#070d26]/70"></div>
            <div class="mx-auto grid max-w-7xl items-center gap-12 px-4 py-16 sm:px-6 md:py-20 lg:grid-cols-[1fr_0.8fr] lg:items-start lg:px-8 lg:py-14">
                <div class="max-w-2xl">
                    <p class="inline-flex items-center gap-2 text-sm font-bold tracking-wide text-brand-lime uppercase"><x-lucide-landmark class="size-4" aria-hidden="true" /> Your digital barangay</p>
                    <h1 class="mt-5 text-4xl font-extrabold tracking-tight sm:text-5xl lg:text-6xl">Serbisyo nga mas duol sa matag Paknaanon.</h1>
                    <p class="mt-5 max-w-xl text-lg leading-8 text-slate-600">Book barangay services, report community concerns, and stay informed — all in one convenient platform.</p>
                    <div class="mt-8 flex flex-wrap gap-3">
                        @auth <a href="{{ route('home.show') }}" class="inline-flex min-h-12 items-center rounded-xl bg-brand-green px-5 font-semibold text-white shadow-sm hover:bg-brand-deep">Go to Home <x-lucide-arrow-right class="ml-2 size-4" aria-hidden="true" /></a>
                        @else <a href="{{ route('register') }}" class="inline-flex min-h-12 items-center rounded-xl bg-brand-green px-5 font-semibold text-white shadow-sm hover:bg-brand-deep">Get Started <x-lucide-arrow-right class="ml-2 size-4" aria-hidden="true" /></a> @endauth
                        <a href="#install-app" class="inline-flex min-h-12 items-center rounded-xl bg-brand-lime px-5 font-semibold text-brand-ink shadow-sm hover:bg-brand-lime/90 focus-visible:ring-2 focus-visible:ring-white focus-visible:outline-none"><x-lucide-download class="mr-2 size-4" aria-hidden="true" />Download Now</a>
                        <a href="#services" class="inline-flex min-h-12 items-center rounded-xl border border-white/25 bg-white/10 px-5 font-semibold text-white backdrop-blur-sm hover:bg-white/20">Explore Services</a>
                    </div>
                    <p class="mt-5 inline-flex items-center gap-2 text-sm text-white/75"><x-lucide-smartphone class="size-4 text-brand-lime" aria-hidden="true" /> Accessible on any device. No app download required.</p>
                    <div class="mt-10 flex max-w-xl flex-wrap items-center gap-3 text-sm">
                        <span class="inline-flex items-center gap-2 rounded-xl border border-white/20 bg-white/10 px-3 py-2 font-semibold text-white"><x-lucide-landmark class="size-4 text-brand-lime" aria-hidden="true" />Barangay Paknaan</span>
                        <span aria-hidden="true" class="hidden items-center gap-1 text-brand-lime sm:inline-flex"><span class="h-px w-6 bg-brand-lime"></span><x-lucide-git-branch class="size-5" /></span>
                        <span class="inline-flex items-center gap-2 rounded-xl bg-white/8 px-3 py-2 text-white/90"><x-lucide-users-round class="size-4 text-brand-lime" aria-hidden="true" />Residents</span>
                        <span class="inline-flex items-center gap-2 rounded-xl bg-white/8 px-3 py-2 text-white/90"><x-lucide-calendar-check class="size-4 text-brand-lime" aria-hidden="true" />Services</span>
                        <span class="inline-flex items-center gap-2 rounded-xl bg-white/8 px-3 py-2 text-white/90"><x-lucide-bell-ring class="size-4 text-brand-lime" aria-hidden="true" />Updates</span>
                    </div>
                </div>
                <div class="relative mx-auto w-full max-w-sm">
                    <div aria-hidden="true" class="absolute -inset-6 rounded-full bg-brand-sky/25 blur-3xl"></div>
                    <img src="/images/paknaan-prisms-app-mockup.png" alt="Paknaan PRISMS app shown on a mobile phone" width="1024" height="1536" class="relative mx-auto h-auto w-full drop-shadow-2xl" fetchpriority="high">
                </div>
            </div>
        </section>

        <section class="bg-[#0b153f] text-white"><div class="mx-auto grid max-w-7xl grid-cols-2 gap-5 px-4 py-5 text-center text-sm font-semibold sm:grid-cols-4 sm:px-6 lg:px-8"><span class="grid justify-items-center gap-1"><x-lucide-smartphone class="size-5 text-brand-lime" aria-hidden="true" />Easy to Access</span><span class="grid justify-items-center gap-1"><x-lucide-shield-check class="size-5 text-brand-lime" aria-hidden="true" />Privacy Focused</span><span class="grid justify-items-center gap-1"><x-lucide-users-round class="size-5 text-brand-lime" aria-hidden="true" />Community Centered</span><span class="grid justify-items-center gap-1"><x-lucide-wifi class="size-5 text-brand-lime" aria-hidden="true" />Mobile Friendly</span></div></section>


        <section id="services" class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8"><div class="mx-auto max-w-2xl text-center"><p class="text-sm font-bold tracking-wide text-brand-green uppercase">Our services</p><h2 class="mt-2 text-3xl font-bold tracking-tight">What can we help you with?</h2><p class="mt-3 text-slate-600">Explore available barangay services and schedule your visit conveniently.</p></div><div class="mt-9 grid grid-cols-2 gap-3 sm:grid-cols-4">@foreach ($services as [$icon, $label])<a href="{{ route('register') }}" class="group grid min-h-32 place-items-center rounded-2xl border bg-white p-4 text-center text-sm font-semibold shadow-sm transition hover:-translate-y-0.5 hover:border-brand-green/40 hover:shadow-md focus-visible:ring-2 focus-visible:ring-brand-green focus-visible:outline-none"><span class="grid size-11 place-items-center rounded-xl bg-[#eef5ff] text-brand-green group-hover:bg-sky-100"><x-dynamic-component :component="'lucide-'.$icon" class="size-5" aria-hidden="true" /></span><span class="mt-3">{{ $label }}</span></a>@endforeach</div><p class="mt-5 text-center text-sm text-slate-500">Appointments require sign-in and resident verification. Online document issuance is not available.</p></section>

        <section id="about" class="bg-[#eef5ff]"><div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8"><div class="mx-auto max-w-2xl text-center"><p class="text-sm font-bold tracking-wide text-brand-green uppercase">Built for our community</p><h2 class="mt-2 text-3xl font-bold tracking-tight">One platform. Many possibilities.</h2></div><div class="mt-9 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">@foreach ($features as [$icon, $title, $text])<article class="rounded-2xl bg-white p-6 shadow-sm"><x-dynamic-component :component="'lucide-'.$icon" class="size-6 text-brand-green" aria-hidden="true" /><h3 class="mt-5 text-lg font-bold">{{ $title }}</h3><p class="mt-2 text-sm leading-6 text-slate-600">{{ $text }}</p></article>@endforeach</div></div></section>

        <section id="how-it-works" class="mx-auto max-w-7xl px-4 py-16 text-center sm:px-6 lg:px-8"><p class="text-sm font-bold tracking-wide text-brand-green uppercase">Simple and convenient</p><h2 class="mt-2 text-3xl font-bold tracking-tight">Get started in 3 easy steps</h2><ol class="mt-10 grid gap-8 md:grid-cols-3">@foreach ($steps as [$icon, $title, $text])<li><span class="mx-auto grid size-14 place-items-center rounded-full bg-brand-green text-white"><x-dynamic-component :component="'lucide-'.$icon" class="size-6" aria-hidden="true" /></span><p class="mt-4 text-xs font-bold tracking-wide text-slate-500 uppercase">Step {{ $loop->iteration }}</p><h3 class="mt-2 font-bold">{{ $title }}</h3><p class="mt-2 text-sm text-slate-600">{{ $text }}</p></li>@endforeach</ol></section>

        <section class="bg-[#0b153f] text-white"><div class="mx-auto grid max-w-7xl gap-8 px-4 py-14 sm:px-6 lg:grid-cols-2 lg:px-8"><div><p class="text-sm font-bold tracking-wide text-brand-lime uppercase">Powered by intelligence</p><h2 class="mt-3 text-3xl font-bold">Naay pangutana? Ask PRISMS AI.</h2><p class="mt-4 max-w-lg leading-7 text-white/80">Your intelligent barangay assistant can guide you through available services, requirements, appointments, and community announcements.</p><a href="{{ route('login') }}" class="mt-7 inline-flex min-h-11 items-center rounded-xl bg-white px-4 font-semibold text-[#0b153f] hover:bg-sky-50">Ask PRISMS AI <x-lucide-arrow-right class="ml-2 size-4" aria-hidden="true" /></a></div><img src="/images/prisms-ai-chat-widget.png" alt="PRISMS AI chat widget showing a barangay clearance inquiry" class="w-full self-center" loading="lazy"></div></section>

        <section id="announcements" class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8"><div><p class="text-sm font-bold tracking-wide text-brand-green uppercase">Community updates</p><h2 class="mt-2 text-3xl font-bold tracking-tight">Barangay Announcements</h2></div><div class="mt-8 rounded-2xl border border-dashed bg-[#eef5ff] p-8 text-center"><x-lucide-megaphone class="mx-auto size-8 text-brand-green" aria-hidden="true" /><h3 class="mt-3 font-bold">No published announcements yet</h3><p class="mt-2 text-sm text-slate-600">Official barangay announcements will appear here when publishing is available.</p></div><div class="mt-8 grid gap-4 sm:grid-cols-3"><article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-white/10 dark:bg-[#111a3d]"><img src="/images/community-assembly.jpg" alt="Residents attending a community assembly" class="h-52 w-full object-cover" loading="lazy"><div class="p-4"><h3 class="font-bold">Barangay Assembly</h3><p class="mt-1 text-sm text-slate-600 dark:text-slate-300">Residents gathering for a community meeting.</p></div></article><article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-white/10 dark:bg-[#111a3d]"><img src="/images/community-clean-and-green.jpg" alt="Volunteers supporting a community cleanup" class="h-52 w-full object-cover" loading="lazy"><div class="p-4"><h3 class="font-bold">Clean and Green</h3><p class="mt-1 text-sm text-slate-600 dark:text-slate-300">Volunteers helping care for Paknaan.</p></div></article><article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-white/10 dark:bg-[#111a3d]"><img src="/images/community-health-outreach.jpg" alt="Health outreach activity in the barangay" class="h-52 w-full object-cover" loading="lazy"><div class="p-4"><h3 class="font-bold">Health Outreach</h3><p class="mt-1 text-sm text-slate-600 dark:text-slate-300">Community health support in the barangay.</p></div></article></div><p class="mt-3 text-center text-xs text-slate-500">Community imagery from Barangay Paknaan activities; not announcement records.</p></section>

        <section id="install-app" class="bg-[#eef5ff]"><div class="mx-auto grid max-w-7xl gap-6 px-4 py-14 text-center sm:px-6 lg:px-8"><h2 class="text-3xl font-bold tracking-tight text-[#0b153f]">Your barangay, always within reach.</h2><p class="mx-auto max-w-xl text-slate-600">Access PRISMS directly from your smartphone, tablet, or computer. Install it from a supported browser when available.</p><div class="mx-auto"><x-install-button /></div></div></section>

        <section id="leadership" class="bg-sky-50"><div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8"><div class="mx-auto max-w-2xl text-center"><p class="text-sm font-bold tracking-wide text-brand-green uppercase">Barangay Paknaan</p><h2 class="mt-2 text-3xl font-bold tracking-tight text-brand-ink">Your Barangay Leadership</h2><p class="mt-3 text-slate-600">Serving the Paknaan community with integrity and accessible public service.</p></div><img src="/images/paknaan-barangay-leadership.png" alt="Barangay Paknaan captain and councilors" class="mt-9 w-full rounded-2xl border border-brand-green/15 bg-brand-ink object-contain shadow-lg"></div></section>

        <section class="bg-sky-50"><div class="mx-auto max-w-7xl px-4 py-16 text-center sm:px-6 lg:px-8"><h2 class="text-3xl font-bold tracking-tight text-[#0b153f]">A smarter barangay starts with you.</h2><p class="mt-3 text-slate-600">Be connected. Be informed. Be part of a better Paknaan.</p><div class="mt-7 flex justify-center gap-3">@auth <a href="{{ route('home.show') }}" class="inline-flex min-h-12 items-center rounded-xl bg-brand-green px-5 font-semibold text-white hover:bg-brand-deep">Go to Home</a> @else <a href="{{ route('register') }}" class="inline-flex min-h-12 items-center rounded-xl bg-brand-green px-5 font-semibold text-white hover:bg-brand-deep">Create Your Account <x-lucide-arrow-right class="ml-2 size-4" aria-hidden="true" /></a><a href="{{ route('login') }}" class="inline-flex min-h-12 items-center rounded-xl border bg-white px-5 font-semibold text-brand-green hover:bg-sky-50">Sign In</a> @endauth</div></div></section>

        <footer class="bg-[#0b153f] text-white"><div class="mx-auto grid max-w-7xl gap-10 px-4 py-12 sm:px-6 md:grid-cols-3 lg:px-8"><div><img src="/images/prism-wordmark-logo.png" alt="PRISM" class="h-9 w-auto"><p class="mt-4 max-w-xs text-sm leading-6 text-white/75">Paknaan Resident Information and Smart Management System. Serbisyo para sa tanan.</p></div><div><h2 class="font-bold">Quick links</h2><ul class="mt-4 grid gap-2 text-sm text-white/75"><li><a href="#services" class="hover:text-white">Services</a></li><li><a href="#announcements" class="hover:text-white">Announcements</a></li><li><a href="#about" class="hover:text-white">About</a></li></ul></div><div><h2 class="font-bold">Visit us</h2><p class="mt-4 text-sm leading-6 text-white/75">Barangay Paknaan<br>Mandaue City, Cebu, Philippines</p><a href="https://www.facebook.com/barangaypaknaanofficialpage" target="_blank" rel="noopener noreferrer" class="mt-4 inline-flex items-center gap-2 rounded-lg text-sm font-semibold text-white/80 hover:text-brand-lime focus-visible:ring-2 focus-visible:ring-brand-lime focus-visible:outline-none"><x-lucide-thumbs-up class="size-4" aria-hidden="true" />Follow us on Facebook <x-lucide-external-link class="size-3.5" aria-hidden="true" /></a></div></div><p class="mx-auto max-w-7xl px-4 pb-4 text-center text-xs text-white/75">Pilot system. Use test accounts only; do not enter real personal information.</p><div class="border-t border-white/15 px-4 py-5 text-center text-xs text-white/70">© {{ now()->year }} Paknaan PRISMS. Serbisyo para sa tanan.</div></footer>
    </main>
</x-public-layout>
