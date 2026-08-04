<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    @include('partials.head')
</head>
<body class="bg-arabesque-light min-h-screen">

    {{-- ===================== الترويسة ===================== --}}
    <header class="bg-arabesque relative overflow-hidden">
        <div class="absolute inset-x-0 bottom-0 divider-gold"></div>

        <div class="mx-auto max-w-5xl px-4 py-7 sm:px-6 sm:py-9">
            <div class="flex items-center gap-4">
                {{-- الشعار --}}
                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl2 border border-gold-500/40 bg-gold-500/10 sm:h-16 sm:w-16">
                    <x-icon name="document" class="h-7 w-7 text-gold-400 sm:h-8 sm:w-8" />
                </div>

                <div class="min-w-0">
                    <h1 class="font-display text-lg font-bold leading-tight text-white sm:text-2xl">
                        نموذج البيانات الذاتية
                    </h1>
                    <p class="mt-1 text-xs leading-relaxed text-navy-200 sm:text-sm">
                        يُرجى تعبئة الحقول التالية بدقّة ومراجعتها قبل الإرسال
                    </p>
                </div>
            </div>
        </div>
    </header>

    {{-- ===================== المحتوى ===================== --}}
    <main class="mx-auto max-w-5xl px-4 py-6 sm:px-6 sm:py-10">
        {{ $slot }}
    </main>

    {{-- ===================== التذييل ===================== --}}
    <footer class="mt-8 border-t border-navy-100 bg-white/60">
        <div class="mx-auto flex max-w-5xl flex-col items-center gap-2 px-4 py-6 text-center sm:px-6">
            <div class="flex items-center gap-2 text-xs font-semibold text-navy-500">
                <x-icon name="shield" class="h-4 w-4 text-gold-600" />
                <span>جميع البيانات المُدخلة تُحفظ بسرّية تامة</span>
            </div>
            <p class="text-xs text-navy-400">
                &copy; {{ now()->year }} — جميع الحقوق محفوظة
            </p>
        </div>
    </footer>

</body>
</html>
