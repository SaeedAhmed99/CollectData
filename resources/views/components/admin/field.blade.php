@props([
    'label',
    'value' => null,
    'icon' => null,
    'ltr' => false,
])

{{-- عنصر عرض بيانة واحدة في صفحة التفاصيل --}}
<div {{ $attributes->merge(['class' => 'min-w-0']) }}>
    <dt class="flex items-center gap-1.5 text-xs font-semibold text-navy-400">
        @if ($icon)
            <x-icon :name="$icon" class="h-4 w-4 text-navy-300" />
        @endif
        {{ $label }}
    </dt>

    <dd @class([
            'mt-1.5 break-words text-sm font-bold text-navy-900',
            'font-mono' => $ltr,
        ])
        @if ($ltr) dir="ltr" style="text-align: right" @endif>
        {{ filled($value) ? $value : '—' }}
    </dd>
</div>
