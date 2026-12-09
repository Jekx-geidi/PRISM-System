@props(['name', 'id' => null])
@php $id ??= $name; @endphp
<div class="relative">
    <x-input :name="$name" :id="$id" type="password" {{ $attributes->class('pr-12') }} />
    <button type="button" data-password-toggle="{{ $id }}" aria-pressed="false" aria-label="Show password"
            class="absolute inset-y-0 right-0 flex w-12 items-center justify-center rounded-r-md text-muted-foreground hover:text-foreground focus-visible:ring-[3px] focus-visible:ring-ring focus-visible:outline-none">
        <x-lucide-eye class="size-4" aria-hidden="true" />
    </button>
</div>
