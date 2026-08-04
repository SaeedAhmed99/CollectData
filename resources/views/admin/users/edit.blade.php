@php $title = 'تعديل حساب — ' . $user->name; @endphp

<x-layouts.admin>
    <x-slot:header>تعديل الحساب</x-slot:header>
    <x-slot:subheader>{{ $user->name }} — {{ $user->email }}</x-slot:subheader>

    <x-slot:actions>
        <a href="{{ route('admin.users.index') }}" class="btn-outline btn-sm">
            <x-icon name="arrow-right" class="h-4 w-4" />
            <span class="hidden sm:inline">رجوع</span>
        </a>
    </x-slot:actions>

    @if ($user->is(auth()->user()))
        <div class="mb-6 flex items-start gap-3 rounded-xl2 border border-gold-200 bg-gold-50 px-4 py-3.5">
            <x-icon name="exclamation" class="mt-0.5 h-5 w-5 shrink-0 text-gold-600" />
            <p class="text-sm font-semibold leading-relaxed text-gold-900">
                أنت تُعدّل حسابك الخاص. سحبُ صلاحية من نفسك سيمنعك من الوصول إلى القسم المرتبط بها فوراً.
            </p>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.users.update', $user) }}" class="space-y-6">
        @csrf
        @method('PUT')

        @include('partials.user-fields', ['user' => $user, 'groups' => $groups])

        <div class="card sticky bottom-4 z-10">
            <div class="card-body flex flex-col-reverse items-stretch gap-3 sm:flex-row sm:items-center sm:justify-between">
                <a href="{{ route('admin.users.index') }}" class="btn-outline w-full sm:w-auto">
                    <x-icon name="x-mark" class="h-4 w-4" />
                    إلغاء التعديل
                </a>

                <button type="submit" class="btn-gold w-full px-8 py-3 text-base sm:w-auto">
                    <x-icon name="check-circle" class="h-5 w-5" />
                    حفظ التعديلات
                </button>
            </div>
        </div>
    </form>

</x-layouts.admin>
