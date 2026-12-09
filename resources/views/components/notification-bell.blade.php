@props(['unread' => 0, 'badge' => 'bg-brand-green text-white'])
<a href="/notifications" aria-label="{{ $unread > 0 ? "Notifications, {$unread} unread" : 'Notifications' }}"
   {{ $attributes->class('relative inline-flex items-center justify-center focus-visible:ring-2 focus-visible:outline-none') }}>
    <x-lucide-bell class="size-[1.15em]" aria-hidden="true" />
    @if ($unread > 0)
        <span aria-hidden="true" class="absolute top-1 right-1 min-w-5 rounded-full px-1 text-center text-xs font-bold {{ $badge }}">{{ $unread }}</span>
    @endif
</a>
