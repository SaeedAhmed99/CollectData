@php $title = 'عرض السجل — ' . $submission->name; @endphp

<x-layouts.admin>
    <x-slot:header>{{ $submission->name }}</x-slot:header>
    <x-slot:subheader>سجل رقم {{ $submission->id }} — استُلم في {{ $submission->created_at->format('Y/m/d — H:i') }}</x-slot:subheader>

    <x-slot:actions>
        <a href="{{ route('admin.submissions.index') }}" class="btn-outline btn-sm">
            <x-icon name="arrow-right" class="h-4 w-4" />
            <span class="hidden sm:inline">رجوع</span>
        </a>
    </x-slot:actions>

    {{-- ============================================================ --}}
    {{-- شريط الإجراءات                                               --}}
    {{-- ============================================================ --}}
    <div class="mb-6 flex flex-wrap items-center gap-2">
        @can(\App\Support\Permissions::SUBMISSIONS_EDIT)
            <a href="{{ route('admin.submissions.edit', $submission) }}" class="btn-gold">
                <x-icon name="pencil" class="h-4 w-4" />
                تعديل السجل
            </a>
        @endcan

        @can(\App\Support\Permissions::SUBMISSIONS_PRINT)
            <a href="{{ route('admin.submissions.print', $submission) }}" target="_blank" class="btn-primary">
                <x-icon name="printer" class="h-4 w-4" />
                طباعة
            </a>
        @endcan

        <div class="flex-1"></div>

        @can(\App\Support\Permissions::SUBMISSIONS_DELETE)
            <x-admin.delete-button :submission="$submission" variant="full" />
        @endcan
    </div>

    <div class="space-y-6">

        {{-- ============================================================ --}}
        {{-- البيانات الأساسية                                            --}}
        {{-- ============================================================ --}}
        <section class="card">
            <div class="card-header">
                <h2 class="card-title">
                    <x-icon name="identification" class="h-5 w-5 text-gold-600" />
                    البيانات الأساسية
                </h2>
            </div>

            <div class="card-body">
                <dl class="grid gap-x-6 gap-y-5 sm:grid-cols-2 lg:grid-cols-3">
                    <x-admin.field label="الاسم" icon="user" :value="$submission->name" />
                    <x-admin.field label="رقم الهوية" icon="identification" :value="$submission->id_number" ltr />
                    <x-admin.field label="الرتبة" icon="star" :value="$submission->rank" />
                    <x-admin.field label="تاريخ الرتبة" icon="calendar" :value="$submission->rank_date?->format('Y/m/d')" ltr />
                    <x-admin.field label="تاريخ الأخذ" icon="calendar-check" :value="$submission->taking_date?->format('Y/m/d')" ltr />
                </dl>
            </div>
        </section>

        {{-- ============================================================ --}}
        {{-- البيانات الشخصية                                             --}}
        {{-- ============================================================ --}}
        <section class="card">
            <div class="card-header">
                <h2 class="card-title">
                    <x-icon name="user" class="h-5 w-5 text-gold-600" />
                    البيانات الشخصية
                </h2>
            </div>

            <div class="card-body">
                <dl class="grid gap-x-6 gap-y-5 sm:grid-cols-2 lg:grid-cols-3">
                    <x-admin.field label="تاريخ الميلاد" icon="cake" :value="$submission->birth_date?->format('Y/m/d')" ltr />
                    <x-admin.field label="مكان الميلاد" icon="map-pin" :value="$submission->birth_place" />
                    <x-admin.field label="المؤهل العلمي" icon="academic-cap" :value="$submission->qualification" />
                    <x-admin.field label="الحالة الاجتماعية" icon="heart" :value="$submission->maritalStatusLabel()" />
                    <x-admin.field label="عدد الأولاد" icon="users" :value="$submission->children_count" />
                    <x-admin.field label="العنوان" icon="home" :value="$submission->address" class="sm:col-span-2 lg:col-span-1" />
                </dl>
            </div>
        </section>

        {{-- ============================================================ --}}
        {{-- الأولاد                                                      --}}
        {{-- ============================================================ --}}
        <section class="card overflow-hidden">
            <div class="card-header">
                <h2 class="card-title">
                    <x-icon name="users" class="h-5 w-5 text-gold-600" />
                    بيانات الأولاد
                    <span class="badge-navy">{{ $submission->children->count() }}</span>
                </h2>
            </div>

            @if ($submission->children->isEmpty())
                <div class="px-5 py-10 text-center">
                    <x-icon name="users" class="mx-auto h-8 w-8 text-navy-200" />
                    <p class="mt-2 text-sm font-semibold text-navy-500">
                        {{ $submission->isMarried() ? 'لم تُسجَّل بيانات أولاد' : 'الحالة الاجتماعية: أعزب' }}
                    </p>
                </div>
            @else
                {{-- جدول (شاشات كبيرة) --}}
                <div class="hidden overflow-x-auto sm:block">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th class="w-14">#</th>
                                <th>الاسم</th>
                                <th>الجنس</th>
                                <th>تاريخ الميلاد</th>
                                <th>الهوية</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($submission->children as $child)
                                <tr>
                                    <td class="text-xs font-bold text-navy-400">{{ $loop->iteration }}</td>
                                    <td class="font-semibold">{{ $child->name }}</td>
                                    <td>
                                        <span class="{{ $child->gender === 'female' ? 'badge-gold' : 'badge-navy' }}">
                                            {{ $child->genderLabel() }}
                                        </span>
                                    </td>
                                    <td class="text-xs" dir="ltr">{{ $child->birth_date?->format('Y/m/d') ?: '—' }}</td>
                                    <td class="font-mono text-xs" dir="ltr">{{ $child->id_number ?: '—' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- بطاقات (جوال) --}}
                <div class="divide-y divide-navy-100 sm:hidden">
                    @foreach ($submission->children as $child)
                        <div class="p-4">
                            <div class="flex items-center justify-between gap-3">
                                <p class="font-bold text-navy-900">{{ $child->name }}</p>
                                <span class="{{ $child->gender === 'female' ? 'badge-gold' : 'badge-navy' }}">
                                    {{ $child->genderLabel() }}
                                </span>
                            </div>
                            <dl class="mt-2 grid grid-cols-2 gap-3 text-xs">
                                <div>
                                    <dt class="text-navy-400">تاريخ الميلاد</dt>
                                    <dd class="mt-0.5 font-semibold text-navy-800" dir="ltr">
                                        {{ $child->birth_date?->format('Y/m/d') ?: '—' }}
                                    </dd>
                                </div>
                                <div>
                                    <dt class="text-navy-400">الهوية</dt>
                                    <dd class="mt-0.5 font-mono font-semibold text-navy-800" dir="ltr">
                                        {{ $child->id_number ?: '—' }}
                                    </dd>
                                </div>
                            </dl>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        {{-- ============================================================ --}}
        {{-- الدورات                                                      --}}
        {{-- ============================================================ --}}
        <section class="card overflow-hidden">
            <div class="card-header">
                <h2 class="card-title">
                    <x-icon name="book" class="h-5 w-5 text-gold-600" />
                    الدورات
                    <span class="badge-navy">{{ $submission->courses->count() }}</span>
                </h2>
            </div>

            @if ($submission->courses->isEmpty())
                <div class="px-5 py-10 text-center">
                    <x-icon name="book" class="mx-auto h-8 w-8 text-navy-200" />
                    <p class="mt-2 text-sm font-semibold text-navy-500">لم تُسجَّل أي دورات</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th class="w-14">#</th>
                                <th>الدورة</th>
                                <th>مكان الدورة</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($submission->courses as $course)
                                <tr>
                                    <td class="text-xs font-bold text-navy-400">{{ $loop->iteration }}</td>
                                    <td class="font-semibold">{{ $course->name }}</td>
                                    <td class="text-navy-600">{{ $course->place }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        {{-- ============================================================ --}}
        {{-- بيانات السجل                                                 --}}
        {{-- ============================================================ --}}
        <section class="card">
            <div class="card-body">
                <dl class="grid gap-x-6 gap-y-4 text-xs sm:grid-cols-3">
                    <div>
                        <dt class="font-semibold text-navy-400">رقم السجل</dt>
                        <dd class="mt-1 font-bold text-navy-800">{{ $submission->id }}</dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-navy-400">تاريخ الاستلام</dt>
                        <dd class="mt-1 font-bold text-navy-800" dir="ltr">
                            {{ $submission->created_at->format('Y/m/d — H:i') }}
                        </dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-navy-400">آخر تعديل</dt>
                        <dd class="mt-1 font-bold text-navy-800" dir="ltr">
                            {{ $submission->updated_at->format('Y/m/d — H:i') }}
                        </dd>
                    </div>
                </dl>
            </div>
        </section>
    </div>

</x-layouts.admin>
