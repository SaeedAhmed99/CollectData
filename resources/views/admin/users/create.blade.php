@php $title = 'إنشاء حساب جديد'; @endphp

<x-layouts.admin>
    <x-slot:header>إنشاء حساب جديد</x-slot:header>
    <x-slot:subheader>أدخل بيانات الحساب وحدّد صلاحياته على لوحة التحكم</x-slot:subheader>

    <x-slot:actions>
        <a href="{{ route('admin.users.index') }}" class="btn-outline btn-sm">
            <x-icon name="arrow-right" class="h-4 w-4" />
            <span class="hidden sm:inline">رجوع</span>
        </a>
    </x-slot:actions>

    <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-6">
        @csrf

        @include('partials.user-fields', ['groups' => $groups])

        <div class="card sticky bottom-4 z-10">
            <div class="card-body flex flex-col-reverse items-stretch gap-3 sm:flex-row sm:items-center sm:justify-between">
                <a href="{{ route('admin.users.index') }}" class="btn-outline w-full sm:w-auto">
                    <x-icon name="x-mark" class="h-4 w-4" />
                    إلغاء
                </a>

                <button type="submit" class="btn-gold w-full px-8 py-3 text-base sm:w-auto">
                    <x-icon name="check-circle" class="h-5 w-5" />
                    إنشاء الحساب
                </button>
            </div>
        </div>
    </form>

</x-layouts.admin>
