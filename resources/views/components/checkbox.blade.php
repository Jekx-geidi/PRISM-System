@props(['name', 'id' => null, 'checked' => false])
@php $id ??= $name; @endphp
<input type="checkbox" id="{{ $id }}" name="{{ $name }}" value="1" @checked(old($name, $checked))
       @if ($errors->has($name)) aria-invalid="true" aria-describedby="{{ $name }}-error" @endif
       {{ $attributes->class('size-5 shrink-0 rounded border-input accent-primary focus-visible:ring-[3px] focus-visible:ring-ring/50 focus-visible:outline-none') }}>
