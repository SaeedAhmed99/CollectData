@php $title = 'تسجيل الدخول'; @endphp

<x-layouts.auth>

    <div class="mb-8 text-center">
        <div class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-navy-800 lg:hidden">
            <x-icon name="lock" class="h-6 w-6 text-gold-400" />
        </div>

        <h2 class="font-display text-2xl font-bold text-navy-900">تسجيل الدخول</h2>
        <div class="divider-gold mx-auto my-4 max-w-[6rem] rounded-full"></div>
        <p class="text-sm text-navy-500">أدخل بيانات حسابك للوصول إلى لوحة التحكم</p>
    </div>

    {{-- حالة الجلسة --}}
    @if (session('status'))
        <div class="mb-5 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800">
            {{ session('status') }}
        </div>
    @endif

    {{-- أخطاء الدخول --}}
    @if ($errors->any())
        <div class="mb-5 flex items-start gap-3 rounded-lg border border-red-200 bg-red-50 px-4 py-3">
            <x-icon name="exclamation" class="mt-0.5 h-5 w-5 shrink-0 text-red-600" />
            <div class="text-sm font-semibold leading-relaxed text-red-800">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        {{-- البريد الإلكتروني --}}
        <div>
            <label for="email" class="form-label">البريد الإلكتروني</label>
            <div class="relative">
                <input type="email" id="email" name="email" value="{{ old('email') }}"
                       required autofocus autocomplete="username"
                       placeholder="admin@example.com"
                       class="form-input pr-10 @error('email') form-input-error @enderror">
                <x-icon name="mail" class="pointer-events-none absolute right-3 top-1/2 h-5 w-5 -translate-y-1/2 text-navy-300" />
            </div>
        </div>

        {{-- كلمة المرور --}}
        <div x-data="{ show: false }">
            <label for="password" class="form-label">كلمة المرور</label>
            <div class="relative">
                <input :type="show ? 'text' : 'password'" id="password" name="password"
                       required autocomplete="current-password"
                       placeholder="••••••••"
                       class="form-input pl-10 pr-10 @error('password') form-input-error @enderror">

                <x-icon name="lock" class="pointer-events-none absolute right-3 top-1/2 h-5 w-5 -translate-y-1/2 text-navy-300" />

                <button type="button" @click="show = !show"
                        class="absolute left-2 top-1/2 -translate-y-1/2 rounded-md p-1.5 text-navy-400 transition hover:bg-navy-50 hover:text-navy-700"
                        :aria-label="show ? 'إخفاء كلمة المرور' : 'إظهار كلمة المرور'">
                    <x-icon name="eye" class="h-4 w-4" />
                </button>
            </div>
        </div>

        {{-- تذكّرني --}}
        <label class="flex cursor-pointer select-none items-center gap-2.5">
            <input type="checkbox" name="remember"
                   class="h-4 w-4 rounded border-navy-300 text-navy-800 focus:ring-gold-400">
            <span class="text-sm font-medium text-navy-600">تذكّرني على هذا الجهاز</span>
        </label>

        <button type="submit" class="btn-primary w-full py-3">
            <x-icon name="logout" class="h-5 w-5 rotate-180" />
            دخول
        </button>
    </form>

    <div class="mt-8 border-t border-navy-100 pt-5 text-center">
        <a href="{{ route('form.create') }}"
           class="inline-flex items-center gap-2 text-sm font-semibold text-navy-500 transition hover:text-gold-700">
            <x-icon name="document" class="h-4 w-4" />
            الانتقال إلى نموذج تعبئة البيانات
        </a>
    </div>

</x-layouts.auth>
