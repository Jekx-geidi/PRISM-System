{{-- Resident navigation: bottom bar on phones, pill menu on wider screens. "Coming soon" items are not links. --}}
<nav aria-label="Resident navigation">
    <ul class="{{ $mobile ? 'grid grid-cols-5' : 'flex items-center gap-1' }}">
        @foreach ($items as $item)
            @php
                $base = $mobile
                    ? 'flex min-h-14 flex-col items-center justify-center gap-1 text-[10px] font-semibold'
                    : 'inline-flex h-10 items-center gap-2 rounded-full px-3 text-sm font-semibold';
                $current = $item['href'] !== null && \App\Support\Navigation::isCurrent($item, $path);
            @endphp
            <li>
                @if ($item['href'] === null)
                    <span aria-disabled="true" title="{{ $item['unavailable'] ?? '' }}" class="{{ $base }} cursor-not-allowed text-muted-foreground/65">
                        <x-dynamic-component :component="'lucide-'.$item['icon']" class="size-4" aria-hidden="true" />
                        <span>{{ $item['label'] }}</span>
                    </span>
                @else
                    <a href="{{ $item['href'] }}" @if ($current) aria-current="page" @endif
                       class="{{ $base }} tap {{ $current ? 'text-brand-green' : 'text-muted-foreground hover:bg-accent hover:text-foreground' }}">
                        <x-dynamic-component :component="'lucide-'.$item['icon']" class="size-4" aria-hidden="true" />
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endif
            </li>
        @endforeach
    </ul>
</nav>
