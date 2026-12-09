@props(['name', 'id' => null, 'type' => 'text', 'value' => null])
@php
    $id ??= $name;
    $invalid = $errors->has($name);
@endphp
<input id="{{ $id }}" name="{{ $name }}" type="{{ $type }}"
       @if ($type !== 'password') value="{{ old($name, $value) }}" @endif
       @if ($invalid) aria-invalid="true" aria-describedby="{{ $name }}-error" @endif
       {{ $attributes->class([
           'flex h-12 w-full min-w-0 rounded-md border border-input bg-transparent px-3 py-1 text-base shadow-xs outline-none placeholder:text-muted-foreground',
           'focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50',
           'aria-invalid:border-destructive aria-invalid:ring-destructive/20 disabled:cursor-not-allowed disabled:opacity-50',
       ]) }}>
