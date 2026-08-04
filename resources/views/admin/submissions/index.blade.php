@php
    $title = 'سجلات البيانات';
    $hasFilters = collect($filters)->filter(fn ($v) => $v !== '')->isNotEmpty();
@endphp

<x-layouts.admin>
    <x-slot:header>سجلات البيانات الذاتية</x-slot:header>
    <x-slot:subheader>{{ number_format($stats['total']) }} سجل مُستلم في النظام</x-slot:subheader>

    {{-- ============================================================ --}}
    {{-- بطاقات الإحصائيات                                            --}}
    {{-- ============================================================ --}}
    <div class="mb-6 grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
        @foreach ([
            ['label' => 'إجمالي السجلات', 'value' => $stats['total'], 'icon' => 'table', 'tone' => 'navy'],
            ['label' => 'متزوج', 'value' => $stats['married'], 'icon' => 'heart', 'tone' => 'gold'],
            ['label' => 'أعزب', 'value' => $stats['single'], 'icon' => 'user', 'tone' => 'navy'],
            ['label' => 'وارد اليوم', 'value' => $stats['today'], 'icon' => 'clock', 'tone' => 'green'],
        ] as $card)
            <div class="card p-4">
                <div class="flex items-center gap-3">
                    <div @class([
                        'flex h-10 w-10 shrink-0 items-center justify-center rounded-lg',
                        'bg-navy-100 text-navy-700' => $card['tone'] === 'navy',
                        'bg-gold-100 text-gold-700' => $card['tone'] === 'gold',
                        'bg-emerald-100 text-emerald-700' => $card['tone'] === 'green',
                    ])>
                        <x-icon :name="$card['icon']" class="h-5 w-5" />
                    </div>
                    <div class="min-w-0">
                        <p class="truncate text-xs font-semibold text-navy-500">{{ $card['label'] }}</p>
                        <p class="font-display text-xl font-bold text-navy-900">{{ number_format($card['value']) }}</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- ============================================================ --}}
    {{-- الفلترة                                                      --}}
    {{-- ============================================================ --}}
    <div x-data="{ open: {{ $hasFilters ? 'true' : 'false' }} }" class="card mb-6">
        <button type="button" @click="open = !open"
                class="flex w-full items-center justify-between gap-3 px-5 py-4 text-right">
            <span class="card-title">
                <x-icon name="filter" class="h-5 w-5 text-gold-600" />
                البحث والفلترة
                @if ($hasFilters)
                    <span class="badge-gold">مُطبَّق</span>
                @endif
            </span>
            <x-icon name="arrow-left" class="h-4 w-4 shrink-0 text-navy-400 transition"
                    x-bind:class="open ? 'rotate-90' : '-rotate-90'" />
        </button>

        <div x-show="open" x-cloak class="border-t border-navy-100 p-5">
            <form method="GET" action="{{ route('admin.submissions.index') }}" class="space-y-4">
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    {{-- بحث عام --}}
                    <div class="sm:col-span-2 lg:col-span-3">
                        <label for="q" class="form-label">بحث عام</label>
                        <div class="relative">
                            <input type="search" id="q" name="q" value="{{ $filters['q'] }}"
                                   placeholder="الاسم، رقم الهوية، مكان الميلاد، أو العنوان"
                                   class="form-input pr-10">
                            <x-icon name="search" class="pointer-events-none absolute right-3 top-1/2 h-5 w-5 -translate-y-1/2 text-navy-300" />
                        </div>
                    </div>

                    {{-- الرتبة --}}
                    <div>
                        <label for="rank" class="form-label">الرتبة</label>
                        <select id="rank" name="rank" class="form-select">
                            <option value="">— الكل —</option>
                            @foreach ($ranks as $rank)
                                <option value="{{ $rank }}" @selected($filters['rank'] === $rank)>{{ $rank }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- الحالة الاجتماعية --}}
                    <div>
                        <label for="marital_status" class="form-label">الحالة الاجتماعية</label>
                        <select id="marital_status" name="marital_status" class="form-select">
                            <option value="">— الكل —</option>
                            <option value="single" @selected($filters['marital_status'] === 'single')>أعزب</option>
                            <option value="married" @selected($filters['marital_status'] === 'married')>متزوج</option>
                        </select>
                    </div>

                    {{-- المؤهل العلمي --}}
                    <div>
                        <label for="qualification" class="form-label">المؤهل العلمي</label>
                        <select id="qualification" name="qualification" class="form-select">
                            <option value="">— الكل —</option>
                            @foreach ($qualifications as $qualification)
                                <option value="{{ $qualification }}" @selected($filters['qualification'] === $qualification)>
                                    {{ $qualification }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- من تاريخ --}}
                    <div>
                        <label for="from" class="form-label">تاريخ الاستلام — من</label>
                        <x-date-input id="from" name="from" :value="$filters['from']" />
                    </div>

                    {{-- إلى تاريخ --}}
                    <div>
                        <label for="to" class="form-label">تاريخ الاستلام — إلى</label>
                        <x-date-input id="to" name="to" :value="$filters['to']" />
                    </div>

                    {{-- عدد الصفوف --}}
                    <div>
                        <label for="per_page" class="form-label">عدد الصفوف بالصفحة</label>
                        <select id="per_page" name="per_page" class="form-select">
                            @foreach ($perPageOptions as $option)
                                <option value="{{ $option }}" @selected($perPage === $option)>{{ $option }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2 border-t border-navy-100 pt-4">
                    <button type="submit" class="btn-primary">
                        <x-icon name="search" class="h-4 w-4" />
                        تطبيق الفلترة
                    </button>

                    @if ($hasFilters)
                        <a href="{{ route('admin.submissions.index') }}" class="btn-outline">
                            <x-icon name="refresh" class="h-4 w-4" />
                            إلغاء الفلترة
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    {{-- ============================================================ --}}
    {{-- الجدول                                                       --}}
    {{-- ============================================================ --}}
    <div class="card overflow-hidden">
        <div class="card-header">
            <h2 class="card-title">
                <x-icon name="table" class="h-5 w-5 text-navy-500" />
                النتائج
                <span class="badge-navy">{{ number_format($submissions->total()) }}</span>
            </h2>
        </div>

        @if ($submissions->isEmpty())
            {{-- ---------- لا نتائج ---------- --}}
            <div class="px-6 py-16 text-center">
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-navy-50">
                    <x-icon name="table" class="h-8 w-8 text-navy-300" />
                </div>
                <p class="mt-4 text-base font-bold text-navy-800">
                    {{ $hasFilters ? 'لا توجد نتائج مطابقة' : 'لا توجد سجلات بعد' }}
                </p>
                <p class="mt-1.5 text-sm text-navy-500">
                    {{ $hasFilters
                        ? 'جرّب تعديل معايير البحث أو إلغاء الفلترة.'
                        : 'ستظهر السجلات هنا بمجرّد أن يقوم أحدهم بتعبئة النموذج.' }}
                </p>

                @if ($hasFilters)
                    <a href="{{ route('admin.submissions.index') }}" class="btn-outline mt-5">
                        <x-icon name="refresh" class="h-4 w-4" />
                        إلغاء الفلترة
                    </a>
                @endif
            </div>
        @else
            {{-- ---------- جدول (شاشات كبيرة) ---------- --}}
            <div class="hidden overflow-x-auto lg:block">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th class="w-14">#</th>
                            <th>الاسم</th>
                            <th>رقم الهوية</th>
                            <th>الرتبة</th>
                            <th>تاريخ الرتبة</th>
                            <th>الحالة</th>
                            <th class="text-center">الأولاد</th>
                            <th class="text-center">الدورات</th>
                            <th>تاريخ الاستلام</th>
                            <th class="text-center">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($submissions as $submission)
                            <tr>
                                <td class="text-xs font-bold text-navy-400">
                                    {{ $loop->iteration + ($submissions->currentPage() - 1) * $submissions->perPage() }}
                                </td>

                                <td>
                                    <a href="{{ route('admin.submissions.show', $submission) }}"
                                       class="font-bold text-navy-900 transition hover:text-gold-700">
                                        {{ $submission->name }}
                                    </a>
                                </td>

                                <td class="font-mono text-xs" dir="ltr">{{ $submission->id_number }}</td>

                                <td><span class="badge-navy">{{ $submission->rank }}</span></td>

                                <td class="whitespace-nowrap text-xs" dir="ltr">
                                    {{ $submission->rank_date?->format('Y/m/d') }}
                                </td>

                                <td>
                                    <span class="{{ $submission->isMarried() ? 'badge-gold' : 'badge-gray' }}">
                                        {{ $submission->maritalStatusLabel() }}
                                    </span>
                                </td>

                                <td class="text-center text-xs font-bold">{{ $submission->children_count }}</td>

                                <td class="text-center text-xs font-bold">{{ $submission->courses_count }}</td>

                                <td class="whitespace-nowrap text-xs text-navy-500" dir="ltr">
                                    {{ $submission->created_at->format('Y/m/d — H:i') }}
                                </td>

                                {{-- الإجراءات --}}
                                <td>
                                    <div class="flex items-center justify-center gap-1.5">
                                        <a href="{{ route('admin.submissions.show', $submission) }}"
                                           class="btn-icon-view" title="عرض">
                                            <x-icon name="eye" class="h-4 w-4" />
                                        </a>

                                        @can(\App\Support\Permissions::SUBMISSIONS_EDIT)
                                            <a href="{{ route('admin.submissions.edit', $submission) }}"
                                               class="btn-icon-edit" title="تعديل">
                                                <x-icon name="pencil" class="h-4 w-4" />
                                            </a>
                                        @endcan

                                        @can(\App\Support\Permissions::SUBMISSIONS_PRINT)
                                            <a href="{{ route('admin.submissions.print', $submission) }}"
                                               target="_blank" class="btn-icon-print" title="طباعة">
                                                <x-icon name="printer" class="h-4 w-4" />
                                            </a>
                                        @endcan

                                        @can(\App\Support\Permissions::SUBMISSIONS_DELETE)
                                            <x-admin.delete-button :submission="$submission" />
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- ---------- بطاقات (جوال وتابلت) ---------- --}}
            <div class="divide-y divide-navy-100 lg:hidden">
                @foreach ($submissions as $submission)
                    <div class="p-4">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0 flex-1">
                                <a href="{{ route('admin.submissions.show', $submission) }}"
                                   class="block truncate text-base font-bold text-navy-900">
                                    {{ $submission->name }}
                                </a>
                                <p class="mt-0.5 font-mono text-xs text-navy-500" dir="ltr">
                                    {{ $submission->id_number }}
                                </p>
                            </div>

                            <span class="{{ $submission->isMarried() ? 'badge-gold' : 'badge-gray' }} shrink-0">
                                {{ $submission->maritalStatusLabel() }}
                            </span>
                        </div>

                        <dl class="mt-3 grid grid-cols-2 gap-x-4 gap-y-2 text-xs">
                            <div>
                                <dt class="text-navy-400">الرتبة</dt>
                                <dd class="mt-0.5 font-semibold text-navy-800">{{ $submission->rank }}</dd>
                            </div>
                            <div>
                                <dt class="text-navy-400">تاريخ الرتبة</dt>
                                <dd class="mt-0.5 font-semibold text-navy-800" dir="ltr">
                                    {{ $submission->rank_date?->format('Y/m/d') }}
                                </dd>
                            </div>
                            <div>
                                <dt class="text-navy-400">الأولاد / الدورات</dt>
                                <dd class="mt-0.5 font-semibold text-navy-800">
                                    {{ $submission->children_count }} / {{ $submission->courses_count }}
                                </dd>
                            </div>
                            <div>
                                <dt class="text-navy-400">تاريخ الاستلام</dt>
                                <dd class="mt-0.5 font-semibold text-navy-800" dir="ltr">
                                    {{ $submission->created_at->format('Y/m/d') }}
                                </dd>
                            </div>
                        </dl>

                        <div class="mt-4 flex items-center gap-2">
                            <a href="{{ route('admin.submissions.show', $submission) }}" class="btn-outline btn-sm flex-1">
                                <x-icon name="eye" class="h-4 w-4" />
                                عرض
                            </a>

                            @can(\App\Support\Permissions::SUBMISSIONS_EDIT)
                                <a href="{{ route('admin.submissions.edit', $submission) }}" class="btn-icon-edit">
                                    <x-icon name="pencil" class="h-4 w-4" />
                                </a>
                            @endcan

                            @can(\App\Support\Permissions::SUBMISSIONS_PRINT)
                                <a href="{{ route('admin.submissions.print', $submission) }}" target="_blank" class="btn-icon-print">
                                    <x-icon name="printer" class="h-4 w-4" />
                                </a>
                            @endcan

                            @can(\App\Support\Permissions::SUBMISSIONS_DELETE)
                                <x-admin.delete-button :submission="$submission" />
                            @endcan
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- ---------- الترقيم ---------- --}}
            <div class="border-t border-navy-100 bg-navy-50/40 px-5 py-4">
                {{ $submissions->links() }}
            </div>
        @endif
    </div>

</x-layouts.admin>
