{{--
    حقول بيانات الحساب — مشتركة بين الإنشاء والتعديل.
    المتوقّع: $user (اختياري — في حالة التعديل فقط).
--}}

@php $record = $user ?? null; @endphp

<section class="card">
    <div class="card-body space-y-5">
        <h2 class="section-title">
            <span class="section-number">١</span>
            بيانات الحساب
        </h2>

        <div class="grid gap-5 sm:grid-cols-2">
            {{-- الاسم --}}
            <div>
                <label for="name" class="form-label">الاسم <span class="text-red-500">*</span></label>
                <div class="relative">
                    <input type="text" id="name" name="name"
                           value="{{ old('name', $record->name ?? '') }}" required
                           placeholder="الاسم الكامل"
                           class="form-input pr-10 @error('name') form-input-error @enderror">
                    <x-icon name="user" class="pointer-events-none absolute right-3 top-1/2 h-5 w-5 -translate-y-1/2 text-navy-300" />
                </div>
                @error('name')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            {{-- البريد الإلكتروني --}}
            <div>
                <label for="email" class="form-label">البريد الإلكتروني <span class="text-red-500">*</span></label>
                <div class="relative">
                    <input type="email" id="email" name="email"
                           value="{{ old('email', $record->email ?? '') }}" required
                           autocomplete="off" placeholder="user@example.com"
                           class="form-input pr-10 @error('email') form-input-error @enderror">
                    <x-icon name="mail" class="pointer-events-none absolute right-3 top-1/2 h-5 w-5 -translate-y-1/2 text-navy-300" />
                </div>
                @error('email')
                    <p class="form-error">{{ $message }}</p>
                @else
                    <p class="form-hint">يُستخدم لتسجيل الدخول إلى لوحة التحكم.</p>
                @enderror
            </div>

            {{-- كلمة المرور --}}
            <div x-data="{ show: false }">
                <label for="password" class="form-label">
                    كلمة المرور
                    @if ($record)
                        <span class="text-xs font-normal text-navy-400">(اتركها فارغة لعدم التغيير)</span>
                    @else
                        <span class="text-red-500">*</span>
                    @endif
                </label>
                <div class="relative">
                    <input :type="show ? 'text' : 'password'" id="password" name="password"
                           @if (! $record) required @endif
                           autocomplete="new-password" placeholder="8 أحرف على الأقل"
                           class="form-input pl-10 pr-10 @error('password') form-input-error @enderror">
                    <x-icon name="lock" class="pointer-events-none absolute right-3 top-1/2 h-5 w-5 -translate-y-1/2 text-navy-300" />
                    <button type="button" @click="show = !show"
                            class="absolute left-2 top-1/2 -translate-y-1/2 rounded-md p-1.5 text-navy-400 transition hover:bg-navy-50 hover:text-navy-700"
                            :aria-label="show ? 'إخفاء كلمة المرور' : 'إظهار كلمة المرور'">
                        <x-icon name="eye" class="h-4 w-4" />
                    </button>
                </div>
                @error('password')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            {{-- تأكيد كلمة المرور --}}
            <div>
                <label for="password_confirmation" class="form-label">
                    تأكيد كلمة المرور
                    @if (! $record)
                        <span class="text-red-500">*</span>
                    @endif
                </label>
                <div class="relative">
                    <input type="password" id="password_confirmation" name="password_confirmation"
                           @if (! $record) required @endif
                           autocomplete="new-password" placeholder="أعد كتابة كلمة المرور"
                           class="form-input pr-10">
                    <x-icon name="lock" class="pointer-events-none absolute right-3 top-1/2 h-5 w-5 -translate-y-1/2 text-navy-300" />
                </div>
            </div>
        </div>
    </div>
</section>

<section class="space-y-4">
    <h2 class="section-title">
        <span class="section-number">٢</span>
        صلاحيات لوحة التحكم
    </h2>

    @include('partials.permission-picker', [
        'groups' => $groups,
        'selected' => old('permissions', $record?->grantedPermissions() ?? []),
    ])
</section>
