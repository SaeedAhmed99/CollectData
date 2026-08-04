@props([
    'name',
    'value' => null,
    'placeholder' => 'يوم / شهر / سنة',
])

{{--
    حقل تاريخ مع عنصر نائب عربي سليم.
    السبب: Chromium يعرض العنصر النائب الأصلي لـ input[type=date] بحروف
    معكوسة في الواجهة العربية، ولا يمكن إصلاحه عبر dir أو direction.
    راجع تنسيقات .date-field في resources/css/app.css
--}}

@php $hasValue = filled($value); @endphp

<div class="date-field" x-data="{ filled: {{ $hasValue ? 'true' : 'false' }} }">
    <input type="date"
           name="{{ $name }}"
           value="{{ $value }}"
           x-init="filled = !! $el.value"
           x-on:input="filled = !! $el.value"
           x-on:change="filled = !! $el.value"
           x-bind:class="{ 'has-value': filled }"
           {{ $attributes->merge(['class' => 'form-input'.($hasValue ? ' has-value' : '')]) }}>

    <span class="date-field__placeholder" x-show="! filled">{{ $placeholder }}</span>
</div>
