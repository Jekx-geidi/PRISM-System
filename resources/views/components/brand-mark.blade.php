@props(['size' => 64, 'variant' => 'prism'])
{{-- PRISM emblem by default; the resident portal may use the supplied Paknaan seal. Decorative next to the wordmark. --}}
@php
    $src = $variant === 'paknaan'
        ? '/images/paknaan-seal.png'
        : ($size > 64 ? '/images/prism-emblem-320.png' : '/images/prism-emblem-128.png');
@endphp
<img src="{{ $src }}" width="{{ $size }}" height="{{ $size }}" alt="" {{ $attributes->class('rounded-full object-cover') }}>
