@php $title = 'تعديل السجل — ' . $submission->name; @endphp

<x-layouts.admin>
    <x-slot:header>تعديل السجل</x-slot:header>
    <x-slot:subheader>{{ $submission->name }} — سجل رقم {{ $submission->id }}</x-slot:subheader>

    <x-slot:actions>
        <a href="{{ route('admin.submissions.show', $submission) }}" class="btn-outline btn-sm">
            <x-icon name="arrow-right" class="h-4 w-4" />
            <span class="hidden sm:inline">إلغاء</span>
        </a>
    </x-slot:actions>

    <form method="POST" action="{{ route('admin.submissions.update', $submission) }}" class="space-y-6"
          x-data="{ idTaken: false }"
          x-on:id-status.window="idTaken = ($event.detail === 'taken')"
          x-on:submit="if (idTaken) $event.preventDefault()">
        @csrf
        @method('PUT')

        @include('partials.submission-form-fields', ['submission' => $submission])

        {{-- ============================================================ --}}
        {{-- الحفظ                                                        --}}
        {{-- ============================================================ --}}
        <div class="card sticky bottom-4 z-10">
            <div class="card-body flex flex-col-reverse items-stretch gap-3 sm:flex-row sm:items-center sm:justify-between">
                <a href="{{ route('admin.submissions.show', $submission) }}" class="btn-outline w-full sm:w-auto">
                    <x-icon name="x-mark" class="h-4 w-4" />
                    إلغاء التعديل
                </a>

                <div class="flex flex-col items-stretch gap-2 sm:flex-row sm:items-center">
                    <p class="flex items-center gap-2 text-xs font-bold text-red-600"
                       x-show="idTaken" x-cloak>
                        <x-icon name="exclamation" class="h-4 w-4 shrink-0" />
                        رقم الهوية مُستخدم في سجل آخر.
                    </p>

                    <button type="submit" class="btn-gold w-full px-8 py-3 text-base sm:w-auto"
                            x-bind:disabled="idTaken">
                        <x-icon name="check-circle" class="h-5 w-5" />
                        حفظ التعديلات
                    </button>
                </div>
            </div>
        </div>
    </form>

</x-layouts.admin>
