{{-- Home action tile. With $unavailable it is a non-link "Coming soon" tile (feature not in the pilot yet). --}}
@php $tile = 'grid min-h-20 content-center gap-1 rounded-xl border bg-card p-3 text-center shadow-xs'; @endphp
@if (! empty($unavailable))
    <span aria-disabled="true" title="{{ $unavailable }}" class="{{ $tile }} cursor-not-allowed opacity-75">
        <span class="mx-auto grid size-9 place-items-center rounded-xl bg-accent text-brand-green">
            <x-dynamic-component :component="'lucide-'.$icon" class="size-4" aria-hidden="true" />
        </span>
        <span>
            <span class="block text-xs font-semibold">{{ $label }}</span>
            <span class="block text-[10px] text-muted-foreground">Coming soon</span>
        </span>
    </span>
@else
    <a href="{{ $href }}" class="{{ $tile }} tap hover:border-brand-green/50 focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none">
        <span class="mx-auto grid size-9 place-items-center rounded-xl bg-accent text-brand-green">
            <x-dynamic-component :component="'lucide-'.$icon" class="size-4" aria-hidden="true" />
        </span>
        <span>
            <span class="block text-xs font-semibold">{{ $label }}</span>
            <span class="block text-[10px] text-muted-foreground">{{ $hint }}</span>
        </span>
    </a>
@endif
