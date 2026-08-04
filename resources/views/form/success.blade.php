@php $title = 'تم إرسال النموذج'; @endphp

<x-layouts.public>

    <div class="card mx-auto max-w-xl overflow-hidden">
        {{-- شريط ذهبي أعلى البطاقة --}}
        <div class="divider-gold"></div>

        <div class="card-body px-6 py-10 text-center sm:px-10">
            {{-- علامة النجاح --}}
            <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-full border-4 border-emerald-100 bg-emerald-50">
                <x-icon name="check-circle" class="h-11 w-11 text-emerald-600" />
            </div>

            <h2 class="font-display mt-6 text-xl font-bold text-navy-900 sm:text-2xl">
                تم إرسال النموذج بنجاح
            </h2>

            <div class="divider-gold mx-auto my-5 max-w-[10rem] rounded-full"></div>

            <p class="text-sm leading-loose text-navy-600 sm:text-base">
                شكراً لك
                <span class="font-bold text-navy-900">{{ session('submitted_name') }}</span>،
                تم حفظ بياناتك في النظام وسيتم مراجعتها من قبل الجهة المختصّة.
            </p>

            <div class="mt-8 rounded-xl2 border border-navy-100 bg-sand-50 px-5 py-4 text-right">
                <p class="flex items-start gap-2 text-xs leading-relaxed text-navy-500">
                    <x-icon name="shield" class="mt-0.5 h-4 w-4 shrink-0 text-gold-600" />
                    بياناتك محفوظة بسرّية تامة. في حال وجود خطأ في البيانات المُرسلة، يُرجى التواصل
                    مع الجهة المختصّة لتصحيحها.
                </p>
            </div>

            <a href="{{ route('form.create') }}" class="btn-outline mt-6 w-full sm:w-auto">
                <x-icon name="plus" class="h-4 w-4" />
                تعبئة نموذج جديد
            </a>
        </div>
    </div>

</x-layouts.public>
