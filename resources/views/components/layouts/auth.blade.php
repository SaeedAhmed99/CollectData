<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    @include('partials.head')
</head>
<body class="min-h-screen bg-navy-950">

    <div class="flex min-h-screen flex-col lg:flex-row">

        {{-- ===================== الجانب التعريفي ===================== --}}
        <aside class="bg-arabesque relative flex shrink-0 items-center overflow-hidden px-6 py-10 lg:w-[46%] lg:px-14 lg:py-0">
            {{-- توهّج ذهبي --}}
            <div class="pointer-events-none absolute -left-24 top-1/4 h-72 w-72 rounded-full bg-gold-500/10 blur-3xl"></div>
            <div class="pointer-events-none absolute -right-16 bottom-0 h-64 w-64 rounded-full bg-gold-400/5 blur-3xl"></div>

            <div class="relative mx-auto w-full max-w-md text-center lg:text-right">
                <div class="mx-auto mb-6 flex h-16 w-16 items-center justify-center rounded-2xl border border-gold-500/40 bg-gold-500/10 lg:mx-0 lg:h-20 lg:w-20">
                    <x-icon name="shield" class="h-8 w-8 text-gold-400 lg:h-10 lg:w-10" />
                </div>

                <h1 class="font-display text-2xl font-bold leading-snug text-white lg:text-4xl">
                    لوحة إدارة<br class="hidden lg:block">
                    <span class="text-gold-400">البيانات الذاتية</span>
                </h1>

                <div class="divider-gold my-6 max-w-[14rem] rounded-full lg:mx-0 mx-auto"></div>

                <p class="text-sm leading-loose text-navy-200 lg:text-base">
                    منظومة متكاملة لاستلام نماذج البيانات الذاتية وإدارتها،
                    مع أدوات بحث وفلترة وطباعة احترافية.
                </p>

                <ul class="mt-8 hidden space-y-3.5 text-sm text-navy-100 lg:block">
                    <li class="flex items-center gap-3">
                        <x-icon name="check-circle" class="h-5 w-5 shrink-0 text-gold-400" />
                        <span>عرض وفلترة جميع النماذج المُستلمة</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <x-icon name="check-circle" class="h-5 w-5 shrink-0 text-gold-400" />
                        <span>تعديل وحذف السجلات بصلاحيات محميّة</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <x-icon name="check-circle" class="h-5 w-5 shrink-0 text-gold-400" />
                        <span>طباعة النماذج بتنسيق رسمي جاهز</span>
                    </li>
                </ul>
            </div>
        </aside>

        {{-- ===================== نموذج الدخول ===================== --}}
        <main class="flex flex-1 items-center justify-center bg-sand-50 px-4 py-10 sm:px-8">
            <div class="w-full max-w-sm">
                {{ $slot }}
            </div>
        </main>

    </div>

</body>
</html>
