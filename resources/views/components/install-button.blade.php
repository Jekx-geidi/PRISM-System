@props(['tone' => 'light'])
{{-- PWA "Install app": native prompt on Chromium, Add-to-Home-Screen steps on iOS (resources/js/modules/pwa.js). --}}
@php
    $button = $tone === 'dark'
        ? 'bg-white/10 text-white ring-1 ring-white/20 hover:bg-white/15 focus-visible:ring-white'
        : 'border bg-card hover:bg-accent focus-visible:ring-ring';
@endphp
<div data-install hidden {{ $attributes->class('grid gap-2') }}>
    <button type="button" data-install-button aria-expanded="false" aria-controls="ios-install-steps"
            class="tap inline-flex h-12 w-full items-center justify-center gap-2 rounded-xl px-4 font-semibold focus-visible:ring-2 focus-visible:outline-none {{ $button }}">
        <x-lucide-download class="size-5" aria-hidden="true" />
        Install app
    </button>
    <ol id="ios-install-steps" data-install-steps hidden
        class="grid gap-2 rounded-xl p-4 text-sm {{ $tone === 'dark' ? 'bg-white/5 text-white/90' : 'bg-accent text-accent-foreground' }}">
        <li class="flex items-center gap-2">1. Tap <x-lucide-share class="size-4" aria-label="Share" role="img" /> Share in Safari.</li>
        <li class="flex items-center gap-2">2. Choose <x-lucide-square-plus class="size-4" aria-hidden="true" /> Add to Home Screen.</li>
        <li>3. Open PRISM from your home screen.</li>
    </ol>
</div>
