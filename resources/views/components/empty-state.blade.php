@props(['title'])
<div {{ $attributes->class('rounded-xl border border-dashed p-6 text-center') }}>
    <p class="font-medium">{{ $title }}</p>
    @if ($slot->isNotEmpty())
        <div class="mt-2 text-sm text-muted-foreground">{{ $slot }}</div>
    @endif
</div>
