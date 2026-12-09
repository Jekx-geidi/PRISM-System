@props(['for', 'required' => false])
<label for="{{ $for }}" {{ $attributes->class('text-sm leading-none font-semibold select-none') }}>
    {{ $slot }}@if ($required){{-- Screen readers announce "required" from the input's own attribute. --}}<span class="text-red-600 dark:text-red-400" aria-hidden="true"> *</span>@endif
</label>
