{{-- Light / dark switch (resources/js/modules/appearance.js keeps the label and icon in sync). --}}
@php $dark = ($appearance ?? 'system') === 'dark'; @endphp
<button type="button" data-theme-toggle onclick="return window.togglePrismTheme(event)" aria-label="{{ $dark ? 'Switch to light mode' : 'Switch to dark mode' }}"
        {{ $attributes->class('inline-flex items-center justify-center focus-visible:ring-2 focus-visible:outline-none') }}>
    <x-lucide-sun data-theme-icon="sun" class="size-[1.15em]" aria-hidden="true" :hidden="! $dark" />
    <x-lucide-moon data-theme-icon="moon" class="size-[1.15em]" aria-hidden="true" :hidden="$dark" />
</button>
