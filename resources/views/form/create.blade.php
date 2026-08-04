@php $title = 'نموذج البيانات الذاتية'; @endphp

<x-layouts.public>

    <x-flash />

    {{-- idTaken تُحدَّث من حدث id-status الذي يبثّه حقل رقم الهوية --}}
    <form method="POST" action="{{ route('form.store') }}" class="space-y-6"
          x-data="{ idTaken: false }"
          x-on:id-status.window="idTaken = ($event.detail === 'taken')"
          x-on:submit="if (idTaken) $event.preventDefault()">
        @csrf

        @include('partials.submission-form-fields')

        {{-- ============================================================ --}}
        {{-- الإرسال                                                      --}}
        {{-- ============================================================ --}}
        <div class="card">
            <div class="card-body flex flex-col-reverse items-stretch gap-3 sm:flex-row sm:items-center sm:justify-between">
                <p class="flex items-center gap-2 text-xs leading-relaxed text-navy-500"
                   x-show="! idTaken">
                    <x-icon name="exclamation" class="h-4 w-4 shrink-0 text-gold-600" />
                    تأكّد من صحة البيانات قبل الإرسال.
                </p>

                <p class="flex items-center gap-2 text-xs font-bold leading-relaxed text-red-600"
                   x-show="idTaken" x-cloak>
                    <x-icon name="exclamation" class="h-4 w-4 shrink-0" />
                    لا يمكن الإرسال: هذا الشخص مُسجَّل مسبقاً.
                </p>

                <button type="submit" class="btn-gold w-full px-8 py-3 text-base sm:w-auto"
                        x-bind:disabled="idTaken">
                    <x-icon name="check-circle" class="h-5 w-5" />
                    إرسال النموذج
                </button>
            </div>
        </div>
    </form>

</x-layouts.public>
