@props([
    'label',
    'value' => null,
    'ltr' => false,
    'colspan' => 1,
])

{{-- صف بيانة واحدة في ورقة الطباعة --}}
<tr>
    <th class="w-40 border border-navy-300 bg-navy-50 px-3 py-1.5 text-right text-xs font-bold text-navy-700">
        {{ $label }}
    </th>
    <td colspan="{{ $colspan }}"
        class="border border-navy-300 px-3 py-1.5 text-navy-900"
        @if ($ltr) dir="ltr" style="text-align: right" @endif>
        {{ filled($value) ? $value : '—' }}
    </td>
</tr>
