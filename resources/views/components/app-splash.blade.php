{{-- Shown once per mobile session, including normal browser visits and installed-app launches. --}}
<div data-splash aria-hidden="true"
     class="fixed inset-0 z-[60] grid place-items-center overflow-hidden bg-white px-6 motion-safe:animate-splash-out motion-reduce:hidden md:hidden dark:bg-[#070d26]">
    <div class="grid max-w-xs justify-items-center gap-6 text-center motion-safe:animate-splash-logo">
        <img src="/images/onboarding-requests.svg" alt="" class="w-52 max-w-full" />
        <div class="flex items-center gap-3">
            <x-brand-mark :size="56" />
            <span class="text-3xl font-extrabold tracking-tight text-brand-ink dark:text-white">PRISMS</span>
        </div>
        <p class="text-sm font-medium text-brand-green dark:text-brand-lime">Your digital barangay</p>
    </div>
</div>
<script>
    try {
        if (sessionStorage.getItem('prism-splash-seen-v2')) {
            document.querySelector('[data-splash]')?.remove();
        }
        sessionStorage.setItem('prism-splash-seen-v2', '1');
    } catch (e) {}
</script>
