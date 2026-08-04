<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    @php $title = 'طباعة — ' . $submission->name; @endphp
    @include('partials.head')

    <style>
        @page {
            size: A4;
            margin: 12mm;
        }
    </style>
</head>
<body class="bg-navy-100 py-6 print:bg-white print:py-0">

{{-- ============================================================ --}}
{{-- شريط أدوات (لا يُطبع)                                        --}}
{{-- ============================================================ --}}
<div class="no-print mx-auto mb-5 flex max-w-[210mm] flex-wrap items-center justify-between gap-3 px-4">
    <a href="{{ route('admin.submissions.show', $submission) }}" class="btn-outline btn-sm">
        <x-icon name="arrow-right" class="h-4 w-4" />
        رجوع للسجل
    </a>

    <button type="button" onclick="window.print()" class="btn-primary btn-sm">
        <x-icon name="printer" class="h-4 w-4" />
        طباعة
    </button>
</div>

{{-- ============================================================ --}}
{{-- ورقة الطباعة                                                 --}}
{{-- ============================================================ --}}
<div class="print-page mx-auto max-w-[210mm] bg-white p-8 shadow-card print:max-w-none print:p-0 print:shadow-none">

    {{-- ---------------- الترويسة ---------------- --}}
    <header class="border-b-2 border-navy-900 pb-4">
        <div class="flex items-start justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="flex h-14 w-14 items-center justify-center rounded-lg border-2 border-navy-900">
                    <x-icon name="shield" class="h-8 w-8 text-navy-900" />
                </div>
                <div>
                    <h1 class="font-display text-lg font-bold text-navy-950">نموذج البيانات الذاتية</h1>
                    <p class="mt-0.5 text-xs text-navy-600">Personal Data Form</p>
                </div>
            </div>

            <table class="text-[11px] text-navy-700">
                <tr>
                    <td class="pl-3 font-semibold text-navy-500">رقم السجل</td>
                    <td class="font-bold">{{ $submission->id }}</td>
                </tr>
                <tr>
                    <td class="pl-3 font-semibold text-navy-500">تاريخ الاستلام</td>
                    <td class="font-bold" dir="ltr">{{ $submission->created_at->format('Y/m/d') }}</td>
                </tr>
                <tr>
                    <td class="pl-3 font-semibold text-navy-500">تاريخ الطباعة</td>
                    <td class="font-bold" dir="ltr">{{ now()->format('Y/m/d') }}</td>
                </tr>
            </table>
        </div>
    </header>

    <div class="divider-gold mt-1"></div>

    {{-- ---------------- 1. البيانات الأساسية ---------------- --}}
    <section class="mt-6">
        <h2 class="mb-3 bg-navy-900 px-3 py-1.5 text-sm font-bold text-white">أولاً: البيانات الأساسية</h2>

        <table class="w-full border-collapse text-sm">
            <tbody>
                <x-print.row label="الاسم" :value="$submission->name" colspan="3" />
                <x-print.row label="رقم الهوية" :value="$submission->id_number" ltr />
                <x-print.row label="الرتبة" :value="$submission->rank" />
                <x-print.row label="تاريخ الرتبة" :value="$submission->rank_date?->format('Y/m/d')" ltr />
                <x-print.row label="تاريخ الأخذ" :value="$submission->taking_date?->format('Y/m/d')" ltr />
            </tbody>
        </table>
    </section>

    {{-- ---------------- 2. البيانات الشخصية ---------------- --}}
    <section class="mt-6">
        <h2 class="mb-3 bg-navy-900 px-3 py-1.5 text-sm font-bold text-white">ثانياً: البيانات الشخصية</h2>

        <table class="w-full border-collapse text-sm">
            <tbody>
                <x-print.row label="تاريخ الميلاد" :value="$submission->birth_date?->format('Y/m/d')" ltr />
                <x-print.row label="مكان الميلاد" :value="$submission->birth_place" />
                <x-print.row label="المؤهل العلمي" :value="$submission->qualification" />
                <x-print.row label="الحالة الاجتماعية" :value="$submission->maritalStatusLabel()" />
                <x-print.row label="عدد الأولاد" :value="$submission->children_count" />
                <x-print.row label="العنوان" :value="$submission->address" colspan="3" />
            </tbody>
        </table>
    </section>

    {{-- ---------------- 3. الأولاد ---------------- --}}
    <section class="mt-6">
        <h2 class="mb-3 bg-navy-900 px-3 py-1.5 text-sm font-bold text-white">ثالثاً: بيانات الأولاد</h2>

        @if ($submission->children->isEmpty())
            <p class="border border-navy-200 px-3 py-3 text-center text-xs text-navy-500">
                {{ $submission->isMarried() ? 'لا توجد بيانات أولاد مُسجَّلة' : 'الحالة الاجتماعية: أعزب' }}
            </p>
        @else
            <table class="w-full border-collapse text-sm">
                <thead>
                    <tr class="bg-navy-100">
                        <th class="w-10 border border-navy-300 px-2 py-2 text-xs font-bold">م</th>
                        <th class="border border-navy-300 px-2 py-2 text-right text-xs font-bold">الاسم</th>
                        <th class="w-20 border border-navy-300 px-2 py-2 text-xs font-bold">الجنس</th>
                        <th class="w-28 border border-navy-300 px-2 py-2 text-xs font-bold">تاريخ الميلاد</th>
                        <th class="w-28 border border-navy-300 px-2 py-2 text-xs font-bold">الهوية</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($submission->children as $child)
                        <tr>
                            <td class="border border-navy-300 px-2 py-1.5 text-center text-xs">{{ $loop->iteration }}</td>
                            <td class="border border-navy-300 px-2 py-1.5">{{ $child->name }}</td>
                            <td class="border border-navy-300 px-2 py-1.5 text-center text-xs">{{ $child->genderLabel() }}</td>
                            <td class="border border-navy-300 px-2 py-1.5 text-center text-xs" dir="ltr">
                                {{ $child->birth_date?->format('Y/m/d') ?: '—' }}
                            </td>
                            <td class="border border-navy-300 px-2 py-1.5 text-center text-xs" dir="ltr">
                                {{ $child->id_number ?: '—' }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </section>

    {{-- ---------------- 4. الدورات ---------------- --}}
    <section class="mt-6">
        <h2 class="mb-3 bg-navy-900 px-3 py-1.5 text-sm font-bold text-white">رابعاً: الدورات</h2>

        @if ($submission->courses->isEmpty())
            <p class="border border-navy-200 px-3 py-3 text-center text-xs text-navy-500">
                لا توجد دورات مُسجَّلة
            </p>
        @else
            <table class="w-full border-collapse text-sm">
                <thead>
                    <tr class="bg-navy-100">
                        <th class="w-10 border border-navy-300 px-2 py-2 text-xs font-bold">م</th>
                        <th class="border border-navy-300 px-2 py-2 text-right text-xs font-bold">الدورة</th>
                        <th class="border border-navy-300 px-2 py-2 text-right text-xs font-bold">مكان الدورة</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($submission->courses as $course)
                        <tr>
                            <td class="border border-navy-300 px-2 py-1.5 text-center text-xs">{{ $loop->iteration }}</td>
                            <td class="border border-navy-300 px-2 py-1.5">{{ $course->name }}</td>
                            <td class="border border-navy-300 px-2 py-1.5">{{ $course->place }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </section>

    {{-- ---------------- التوقيعات ---------------- --}}
    <section class="mt-10 grid grid-cols-2 gap-10 text-center text-xs">
        <div>
            <p class="font-bold text-navy-800">توقيع صاحب البيانات</p>
            <div class="mt-10 border-t border-navy-400 pt-1.5 text-navy-500">........................................</div>
        </div>
        <div>
            <p class="font-bold text-navy-800">الجهة المختصّة</p>
            <div class="mt-10 border-t border-navy-400 pt-1.5 text-navy-500">........................................</div>
        </div>
    </section>

    {{-- ---------------- التذييل ---------------- --}}
    <footer class="mt-8 border-t border-navy-200 pt-3 text-center text-[10px] text-navy-400">
        نموذج البيانات الذاتية — سجل رقم {{ $submission->id }} — طُبع بتاريخ {{ now()->format('Y/m/d H:i') }}
    </footer>
</div>

<script>
    // فتح نافذة الطباعة تلقائياً بعد تحميل الخطوط
    window.addEventListener('load', () => {
        if (document.fonts && document.fonts.ready) {
            document.fonts.ready.then(() => setTimeout(() => window.print(), 250));
        } else {
            setTimeout(() => window.print(), 400);
        }
    });
</script>

</body>
</html>
