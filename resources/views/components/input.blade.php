@props(['name', 'id' => null, 'type' => 'text', 'value' => null, 'hint' => null])
@php
    $id ??= $name;
    $invalid = $errors->has($name);
    $describedBy = trim(($hint ?? '').' '.($invalid ? $name.'-error' : ''));
@endphp
<input id="{{ $id }}" name="{{ $name }}" type="{{ $type }}"
       @if ($type !== 'password') value="{{ old($name, $value) }}" @endif
       @if ($invalid) aria-invalid="true" @endif
       @if ($describedBy !== '') aria-describedby="{{ $describedBy }}" @endif
       @if ($hint) data-hint="{{ $hint }}" @endif
       {{ $attributes->class([
           'flex h-12 w-full min-w-0 rounded-[10px] border border-input bg-transparent px-3.5 py-1 text-base shadow-xs outline-none placeholder:text-[#94A3B8]',
           'focus-visible:border-brand-green focus-visible:ring-[3px] focus-visible:ring-brand-green/20',
           'aria-invalid:border-red-600 aria-invalid:ring-red-600/15 disabled:cursor-not-allowed disabled:opacity-50',
       ]) }}>
