@props(['submission', 'variant' => 'icon'])

{{-- زر حذف مع نافذة تأكيد --}}
<div x-data="{ confirming: false }" class="contents">

    @if ($variant === 'icon')
        <button type="button" @click="confirming = true" class="btn-icon-delete" title="حذف">
            <x-icon name="trash" class="h-4 w-4" />
        </button>
    @else
        <button type="button" @click="confirming = true" class="btn-danger">
            <x-icon name="trash" class="h-4 w-4" />
            حذف السجل
        </button>
    @endif

    {{-- نافذة التأكيد --}}
    <template x-teleport="body">
        <div x-show="confirming" x-cloak
             class="fixed inset-0 z-50 flex items-center justify-center p-4"
             dir="rtl">

            {{-- الخلفية --}}
            <div x-show="confirming" x-transition.opacity
                 @click="confirming = false"
                 class="absolute inset-0 bg-navy-950/70 backdrop-blur-sm"></div>

            {{-- الصندوق --}}
            <div x-show="confirming"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 @keydown.escape.window="confirming = false"
                 class="relative w-full max-w-sm rounded-xl2 bg-white p-6 shadow-card-hover">

                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-red-50">
                    <x-icon name="exclamation" class="h-7 w-7 text-red-600" />
                </div>

                <h3 class="mt-4 text-center text-base font-bold text-navy-900">
                    تأكيد حذف السجل
                </h3>

                <p class="mt-2 text-center text-sm leading-relaxed text-navy-600">
                    سيتم حذف سجل
                    <span class="font-bold text-navy-900">«{{ $submission->name }}»</span>
                    نهائياً مع جميع بيانات الأولاد والدورات المرتبطة به.
                    <span class="mt-1 block font-semibold text-red-600">لا يمكن التراجع عن هذه العملية.</span>
                </p>

                <div class="mt-6 flex gap-2">
                    <button type="button" @click="confirming = false" class="btn-outline flex-1">
                        إلغاء
                    </button>

                    <form method="POST" action="{{ route('admin.submissions.destroy', $submission) }}" class="flex-1">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-danger w-full">
                            <x-icon name="trash" class="h-4 w-4" />
                            حذف نهائي
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </template>
</div>
