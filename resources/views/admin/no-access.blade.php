@php $title = 'لا توجد صلاحيات'; @endphp

<x-layouts.admin>
    <x-slot:header>لا توجد صلاحيات</x-slot:header>

    <div class="card mx-auto max-w-lg">
        <div class="card-body px-6 py-12 text-center">
            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-navy-50">
                <x-icon name="lock" class="h-8 w-8 text-navy-300" />
            </div>

            <h2 class="mt-5 text-lg font-bold text-navy-900">حسابك لا يملك أي صلاحية بعد</h2>

            <div class="divider-gold mx-auto my-4 max-w-[8rem] rounded-full"></div>

            <p class="text-sm leading-loose text-navy-600">
                تم إنشاء حسابك بنجاح، لكن لم تُمنح له أي صلاحية على لوحة التحكم حتى الآن.
                يُرجى التواصل مع مدير النظام لمنحك الصلاحيات اللازمة.
            </p>

            <form method="POST" action="{{ route('logout') }}" class="mt-8">
                @csrf
                <button type="submit" class="btn-outline w-full sm:w-auto">
                    <x-icon name="logout" class="h-4 w-4" />
                    تسجيل الخروج
                </button>
            </form>
        </div>
    </div>

</x-layouts.admin>
