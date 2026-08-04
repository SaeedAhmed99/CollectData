{{-- رسائل النجاح / الخطأ العامة --}}

@if (session('success'))
    <div x-data="{ show: true }" x-show="show" x-transition.duration.300ms
         class="mb-5 flex items-start gap-3 rounded-xl2 border border-emerald-200 bg-emerald-50 px-4 py-3.5 text-sm text-emerald-800">
        <x-icon name="check-circle" class="mt-0.5 h-5 w-5 shrink-0 text-emerald-600" />
        <p class="flex-1 font-semibold leading-relaxed">{{ session('success') }}</p>
        <button type="button" @click="show = false"
                class="shrink-0 rounded-md p-0.5 text-emerald-600 transition hover:bg-emerald-100"
                aria-label="إغلاق">
            <x-icon name="x-mark" class="h-4 w-4" />
        </button>
    </div>
@endif

@if (session('error'))
    <div x-data="{ show: true }" x-show="show" x-transition.duration.300ms
         class="mb-5 flex items-start gap-3 rounded-xl2 border border-red-200 bg-red-50 px-4 py-3.5 text-sm text-red-800">
        <x-icon name="exclamation" class="mt-0.5 h-5 w-5 shrink-0 text-red-600" />
        <p class="flex-1 font-semibold leading-relaxed">{{ session('error') }}</p>
        <button type="button" @click="show = false"
                class="shrink-0 rounded-md p-0.5 text-red-600 transition hover:bg-red-100"
                aria-label="إغلاق">
            <x-icon name="x-mark" class="h-4 w-4" />
        </button>
    </div>
@endif

@if ($errors->any())
    <div class="mb-5 rounded-xl2 border border-red-200 bg-red-50 px-4 py-3.5">
        <div class="flex items-start gap-3">
            <x-icon name="exclamation" class="mt-0.5 h-5 w-5 shrink-0 text-red-600" />
            <div class="flex-1">
                <p class="text-sm font-bold text-red-800">
                    يوجد {{ $errors->count() }} خطأ في البيانات المُدخلة، الرجاء المراجعة:
                </p>
                <ul class="mt-2 space-y-1 pr-4 text-xs leading-relaxed text-red-700">
                    @foreach ($errors->all() as $error)
                        <li class="list-disc">{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
@endif
