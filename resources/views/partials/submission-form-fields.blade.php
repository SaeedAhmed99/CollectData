{{--
    حقول نموذج البيانات الذاتية — مشتركة بين صفحة التعبئة العامة وصفحة التعديل.
    المتغيّر المتوقّع: $submission (اختياري — يُمرَّر في حالة التعديل فقط).
--}}

@php
    /** @var \App\Models\Submission|null $record */
    $record = $submission ?? null;

    $initial = [
        'marital_status' => old('marital_status', $record->marital_status ?? ''),
        'children_count' => old('children_count', $record->children_count ?? 0),
        'children' => array_values(old('children', $record
            ? $record->children->map(fn ($child) => [
                'name' => $child->name,
                'gender' => $child->gender,
                'birth_date' => $child->birth_date?->format('Y-m-d'),
                'id_number' => $child->id_number,
            ])->all()
            : [])),
        'courses' => array_values(old('courses', $record
            ? $record->courses->map(fn ($course) => [
                'name' => $course->name,
                'place' => $course->place,
            ])->all()
            : [])),
    ];
@endphp

<div x-data="submissionForm(@js($initial))" class="space-y-6">

    {{-- ============================================================ --}}
    {{-- 1 — البيانات الأساسية                                        --}}
    {{-- ============================================================ --}}
    <section class="card">
        <div class="card-body space-y-5">
            <h2 class="section-title">
                <span class="section-number">١</span>
                البيانات الأساسية
            </h2>

            <div class="grid gap-5 sm:grid-cols-2">
                {{-- الاسم --}}
                <div class="sm:col-span-2">
                    <label for="name" class="form-label">الاسم <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <input type="text" id="name" name="name"
                               value="{{ old('name', $record->name ?? '') }}" required
                               autocomplete="name" placeholder="الاسم الرباعي"
                               class="form-input pr-10 @error('name') form-input-error @enderror">
                        <x-icon name="user" class="pointer-events-none absolute right-3 top-1/2 h-5 w-5 -translate-y-1/2 text-navy-300" />
                    </div>
                    @error('name')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                {{-- رقم الهوية — مع تحقّق فوري من التسجيل المسبق --}}
                <div x-data="idNumberCheck(@js([
                        'value' => old('id_number', $record->id_number ?? ''),
                        'original' => $record->id_number ?? null,
                        'url' => route('form.check-id'),
                     ]))">

                    <label for="id_number" class="form-label">رقم الهوية <span class="text-red-500">*</span></label>

                    <div class="relative">
                        <input type="text" id="id_number" name="id_number"
                               value="{{ old('id_number', $record->id_number ?? '') }}" required
                               inputmode="numeric" maxlength="9" placeholder="9 أرقام"
                               x-model="value"
                               x-on:input.debounce.450ms="check()"
                               x-on:blur="check()"
                               x-bind:class="{ 'form-input-error': status === 'taken' }"
                               class="form-input pl-10 @error('id_number') form-input-error @enderror">

                        {{-- مؤشّر الحالة --}}
                        <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2">
                            <svg x-show="status === 'checking'" x-cloak
                                 class="h-5 w-5 animate-spin text-navy-400" viewBox="0 0 24 24" fill="none">
                                <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" opacity=".25"/>
                                <path d="M22 12a10 10 0 0 0-10-10" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
                            </svg>
                            <span x-show="status === 'available'" x-cloak>
                                <x-icon name="check-circle" class="h-5 w-5 text-emerald-600" />
                            </span>
                            <span x-show="status === 'taken'" x-cloak>
                                <x-icon name="exclamation" class="h-5 w-5 text-red-600" />
                            </span>
                        </span>
                    </div>

                    @error('id_number')
                        <p class="form-error">{{ $message }}</p>
                    @enderror

                    @unless ($errors->has('id_number'))
                        <p class="form-hint" x-show="status === 'idle' || status === 'invalid'">
                            يجب أن يتكون من 9 أرقام
                        </p>
                    @endunless

                    <p x-show="status === 'checking'" x-cloak class="mt-1.5 text-xs text-navy-400">
                        جارٍ التحقق من رقم الهوية…
                    </p>

                    <p x-show="status === 'available'" x-cloak
                       class="mt-1.5 flex items-center gap-1 text-xs font-semibold text-emerald-700">
                        <x-icon name="check-circle" class="h-3.5 w-3.5" />
                        رقم الهوية غير مُسجَّل مسبقاً.
                    </p>

                    <div x-show="status === 'taken'" x-cloak
                         class="mt-2 flex items-start gap-2 rounded-lg border border-red-200 bg-red-50 px-3 py-2.5">
                        <x-icon name="exclamation" class="mt-0.5 h-4 w-4 shrink-0 text-red-600" />
                        <p class="text-xs font-bold leading-relaxed text-red-700">
                            هذا الشخص مُسجَّل مسبقاً في النظام.
                            <span class="mt-0.5 block font-semibold">
                                رقم الهوية موجود في سجل آخر.
                            </span>
                        </p>
                    </div>
                </div>

                {{-- الرتبة --}}
                <div>
                    <label for="rank" class="form-label">الرتبة <span class="text-red-500">*</span></label>
                    <input type="text" id="rank" name="rank"
                           value="{{ old('rank', $record->rank ?? '') }}" required
                           placeholder="مثال: ملازم"
                           class="form-input @error('rank') form-input-error @enderror">
                    @error('rank')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                {{-- تاريخ الرتبة --}}
                <div>
                    <label for="rank_date" class="form-label">تاريخ الرتبة <span class="text-red-500">*</span></label>
                    <x-date-input id="rank_date" name="rank_date" required
                                  :value="old('rank_date', $record?->rank_date?->format('Y-m-d'))"
                                  :class="$errors->has('rank_date') ? 'form-input-error' : ''" />
                    @error('rank_date')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                {{-- تاريخ الأخذ --}}
                <div>
                    <label for="taking_date" class="form-label">تاريخ الأخذ <span class="text-red-500">*</span></label>
                    <x-date-input id="taking_date" name="taking_date" required
                                  :value="old('taking_date', $record?->taking_date?->format('Y-m-d'))"
                                  :class="$errors->has('taking_date') ? 'form-input-error' : ''" />
                    @error('taking_date')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>
    </section>

    {{-- ============================================================ --}}
    {{-- 2 — البيانات الشخصية                                         --}}
    {{-- ============================================================ --}}
    <section class="card">
        <div class="card-body space-y-5">
            <h2 class="section-title">
                <span class="section-number">٢</span>
                البيانات الشخصية
            </h2>

            <div class="grid gap-5 sm:grid-cols-2">
                {{-- تاريخ الميلاد --}}
                <div>
                    <label for="birth_date" class="form-label">تاريخ الميلاد <span class="text-red-500">*</span></label>
                    <x-date-input id="birth_date" name="birth_date" required
                                  :value="old('birth_date', $record?->birth_date?->format('Y-m-d'))"
                                  :max="now()->subDay()->toDateString()"
                                  :class="$errors->has('birth_date') ? 'form-input-error' : ''" />
                    @error('birth_date')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                {{-- مكان الميلاد --}}
                <div>
                    <label for="birth_place" class="form-label">مكان الميلاد <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <input type="text" id="birth_place" name="birth_place"
                               value="{{ old('birth_place', $record->birth_place ?? '') }}" required
                               placeholder="المدينة / القرية"
                               class="form-input pr-10 @error('birth_place') form-input-error @enderror">
                        <x-icon name="map-pin" class="pointer-events-none absolute right-3 top-1/2 h-5 w-5 -translate-y-1/2 text-navy-300" />
                    </div>
                    @error('birth_place')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                {{-- المؤهل العلمي --}}
                <div class="sm:col-span-2">
                    <label for="qualification" class="form-label">المؤهل العلمي <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <input type="text" id="qualification" name="qualification"
                               value="{{ old('qualification', $record->qualification ?? '') }}" required
                               list="qualification-options" placeholder="مثال: بكالوريوس"
                               class="form-input pr-10 @error('qualification') form-input-error @enderror">
                        <x-icon name="academic-cap" class="pointer-events-none absolute right-3 top-1/2 h-5 w-5 -translate-y-1/2 text-navy-300" />
                    </div>
                    <datalist id="qualification-options">
                        <option value="ثانوية عامة"></option>
                        <option value="دبلوم"></option>
                        <option value="بكالوريوس"></option>
                        <option value="ماجستير"></option>
                        <option value="دكتوراه"></option>
                    </datalist>
                    @error('qualification')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                {{-- العنوان --}}
                <div class="sm:col-span-2">
                    <label for="address" class="form-label">العنوان <span class="text-red-500">*</span></label>
                    <textarea id="address" name="address" rows="2" required
                              placeholder="المحافظة — المدينة — الحي / الشارع"
                              class="form-input resize-y @error('address') form-input-error @enderror">{{ old('address', $record->address ?? '') }}</textarea>
                    @error('address')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>
    </section>

    {{-- ============================================================ --}}
    {{-- 3 — الحالة الاجتماعية + الأولاد                              --}}
    {{-- ============================================================ --}}
    <section class="card">
        <div class="card-body space-y-5">
            <h2 class="section-title">
                <span class="section-number">٣</span>
                الحالة الاجتماعية
            </h2>

            <div class="grid gap-5 sm:grid-cols-2">
                {{-- الحالة الاجتماعية --}}
                <div>
                    <label for="marital_status" class="form-label">الحالة الاجتماعية <span class="text-red-500">*</span></label>
                    <select id="marital_status" name="marital_status" required
                            x-model="maritalStatus" @change="onMaritalChange()"
                            class="form-select @error('marital_status') form-input-error @enderror">
                        <option value="" disabled>— اختر الحالة —</option>
                        <option value="single">أعزب</option>
                        <option value="married">متزوج</option>
                    </select>
                    @error('marital_status')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                {{-- عدد الأولاد --}}
                <div>
                    <label for="children_count" class="form-label">عدد الأولاد <span class="text-red-500">*</span></label>
                    <input type="number" id="children_count" name="children_count" min="0" max="30" required
                           x-model.number="childrenCount"
                           :disabled="maritalStatus !== 'married'"
                           class="form-input disabled:cursor-not-allowed disabled:bg-navy-50 disabled:text-navy-400
                                  @error('children_count') form-input-error @enderror">
                    @error('children_count')
                        <p class="form-error">{{ $message }}</p>
                    @else
                        <p class="form-hint" x-show="maritalStatus !== 'married'">
                            يُفعّل هذا الحقل عند اختيار «متزوج»
                        </p>
                        <p x-show="maritalStatus === 'married' && childrenCount !== children.length" x-cloak
                           class="mt-1.5 text-xs font-semibold text-gold-700">
                            تنبيه: عدد الأولاد المُدخل (<span x-text="childrenCount"></span>)
                            لا يطابق عدد الصفوف في الجدول (<span x-text="children.length"></span>).
                        </p>
                    @enderror
                </div>
            </div>

            {{-- ---------------- جدول الأولاد ---------------- --}}
            <div x-show="maritalStatus === 'married'" x-cloak
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 -translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 class="rounded-xl2 border border-gold-200 bg-gold-50/40 p-4 sm:p-5">

                <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                    <h3 class="flex items-center gap-2 text-sm font-bold text-navy-900">
                        <x-icon name="users" class="h-5 w-5 text-gold-600" />
                        بيانات الأولاد
                        <span class="badge-gold" x-text="children.length + ' صف'"></span>
                    </h3>

                    <button type="button" @click="addChild()" class="btn-gold btn-sm">
                        <x-icon name="plus" class="h-4 w-4" />
                        إضافة ابن
                    </button>
                </div>

                {{-- رؤوس الأعمدة (شاشات كبيرة) --}}
                <div class="hidden gap-3 border-b border-gold-200 pb-2 text-xs font-bold text-navy-600 sm:grid sm:grid-cols-[2fr_1fr_1.2fr_1.2fr_auto]">
                    <span>الاسم</span>
                    <span>الجنس</span>
                    <span>تاريخ الميلاد</span>
                    <span>الهوية</span>
                    <span class="w-9"></span>
                </div>

                <div class="space-y-3 sm:space-y-2">
                    <template x-for="(child, index) in children" :key="child._key">
                        <div class="rounded-xl border border-gold-200 bg-white p-3 sm:grid sm:items-start sm:gap-3 sm:rounded-lg sm:border-0 sm:border-b sm:border-gold-100 sm:bg-transparent sm:p-0 sm:pb-2 sm:pt-1 sm:grid-cols-[2fr_1fr_1.2fr_1.2fr_auto]">

                            <div>
                                <label class="form-label sm:hidden">الاسم</label>
                                <input type="text" x-model="child.name"
                                       :name="`children[${index}][name]`"
                                       placeholder="اسم الابن" class="form-input">
                            </div>

                            <div class="mt-3 sm:mt-0">
                                <label class="form-label sm:hidden">الجنس</label>
                                <select x-model="child.gender" :name="`children[${index}][gender]`" class="form-select">
                                    <option value="male">ذكر</option>
                                    <option value="female">أنثى</option>
                                </select>
                            </div>

                            <div class="mt-3 sm:mt-0">
                                <label class="form-label sm:hidden">تاريخ الميلاد</label>
                                <div class="date-field">
                                    <input type="date" x-model="child.birth_date"
                                           :name="`children[${index}][birth_date]`"
                                           :class="{ 'has-value': !! child.birth_date }"
                                           max="{{ now()->toDateString() }}" class="form-input">
                                    <span class="date-field__placeholder" x-show="! child.birth_date">
                                        يوم / شهر / سنة
                                    </span>
                                </div>
                            </div>

                            <div class="mt-3 sm:mt-0">
                                <label class="form-label sm:hidden">الهوية</label>
                                <input type="text" x-model="child.id_number"
                                       :name="`children[${index}][id_number]`"
                                       inputmode="numeric" maxlength="9" placeholder="اختياري"
                                       class="form-input">
                            </div>

                            <div class="mt-3 sm:mt-0">
                                <button type="button" @click="removeChild(index)"
                                        class="btn-icon-delete w-full sm:w-8">
                                    <x-icon name="trash" class="h-4 w-4" />
                                    <span class="ms-2 text-xs font-semibold sm:hidden">حذف الصف</span>
                                </button>
                            </div>
                        </div>
                    </template>
                </div>

                <div x-show="children.length === 0"
                     class="rounded-xl border border-dashed border-gold-300 bg-white/60 px-4 py-7 text-center">
                    <x-icon name="users" class="mx-auto h-8 w-8 text-gold-300" />
                    <p class="mt-2 text-sm font-semibold text-navy-600">لا توجد صفوف بعد</p>
                    <p class="mt-1 text-xs text-navy-400">اضغط «إضافة ابن» لإضافة أول صف</p>
                </div>
            </div>
        </div>
    </section>

    {{-- ============================================================ --}}
    {{-- 4 — الدورات                                                  --}}
    {{-- ============================================================ --}}
    <section class="card">
        <div class="card-body space-y-5">
            <h2 class="section-title">
                <span class="section-number">٤</span>
                الدورات
            </h2>

            <div class="rounded-xl2 border border-navy-100 bg-navy-50/40 p-4 sm:p-5">
                <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                    <h3 class="flex items-center gap-2 text-sm font-bold text-navy-900">
                        <x-icon name="book" class="h-5 w-5 text-navy-500" />
                        الدورات التي حصل عليها
                        <span class="badge-navy" x-text="courses.length + ' صف'"></span>
                    </h3>

                    <button type="button" @click="addCourse()" class="btn-primary btn-sm">
                        <x-icon name="plus" class="h-4 w-4" />
                        إضافة دورة
                    </button>
                </div>

                {{-- رؤوس الأعمدة (شاشات كبيرة) --}}
                <div class="hidden gap-3 border-b border-navy-200 pb-2 text-xs font-bold text-navy-600 sm:grid sm:grid-cols-[1fr_1fr_auto]">
                    <span>الدورة</span>
                    <span>مكان الدورة</span>
                    <span class="w-9"></span>
                </div>

                <div class="space-y-3 sm:space-y-2">
                    <template x-for="(course, index) in courses" :key="course._key">
                        <div class="rounded-xl border border-navy-200 bg-white p-3 sm:grid sm:items-start sm:gap-3 sm:rounded-lg sm:border-0 sm:border-b sm:border-navy-100 sm:bg-transparent sm:p-0 sm:pb-2 sm:pt-1 sm:grid-cols-[1fr_1fr_auto]">

                            <div>
                                <label class="form-label sm:hidden">الدورة</label>
                                <input type="text" x-model="course.name"
                                       :name="`courses[${index}][name]`"
                                       placeholder="اسم الدورة" class="form-input">
                            </div>

                            <div class="mt-3 sm:mt-0">
                                <label class="form-label sm:hidden">مكان الدورة</label>
                                <input type="text" x-model="course.place"
                                       :name="`courses[${index}][place]`"
                                       placeholder="مكان انعقادها" class="form-input">
                            </div>

                            <div class="mt-3 sm:mt-0">
                                <button type="button" @click="removeCourse(index)"
                                        class="btn-icon-delete w-full sm:w-8">
                                    <x-icon name="trash" class="h-4 w-4" />
                                    <span class="ms-2 text-xs font-semibold sm:hidden">حذف الصف</span>
                                </button>
                            </div>
                        </div>
                    </template>
                </div>

                <div x-show="courses.length === 0"
                     class="rounded-xl border border-dashed border-navy-200 bg-white/60 px-4 py-7 text-center">
                    <x-icon name="book" class="mx-auto h-8 w-8 text-navy-200" />
                    <p class="mt-2 text-sm font-semibold text-navy-600">لا توجد دورات مُضافة</p>
                    <p class="mt-1 text-xs text-navy-400">اضغط «إضافة دورة» لإضافة أول صف</p>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
    /**
     * تحقّق فوري من رقم الهوية.
     * الحالات: idle | invalid | checking | available | taken
     * تُبَثّ الحالة على window كي يستطيع زر الإرسال (خارج هذا النطاق) الاستماع لها.
     */
    function idNumberCheck(initial) {
        return {
            value: initial.value || '',
            original: initial.original || null,
            status: 'idle',
            requestId: 0,

            init() {
                // في صفحة التعديل: لا نُظهر تحذيراً لرقم لم يتغيّر.
                if (this.value && this.value !== this.original) {
                    this.check();
                }
            },

            publish() {
                window.dispatchEvent(new CustomEvent('id-status', { detail: this.status }));
            },

            async check() {
                const value = (this.value || '').trim();

                // رقم صاحب السجل نفسه في صفحة التعديل ليس تكراراً.
                if (this.original && value === this.original) {
                    this.status = 'idle';
                    this.publish();
                    return;
                }

                if (!/^\d{9}$/.test(value)) {
                    this.status = value === '' ? 'idle' : 'invalid';
                    this.publish();
                    return;
                }

                const ticket = ++this.requestId;
                this.status = 'checking';
                this.publish();

                try {
                    const response = await fetch(
                        initial.url + '?id_number=' + encodeURIComponent(value),
                        { headers: { 'Accept': 'application/json' } }
                    );

                    if (ticket !== this.requestId) return; // وصل ردّ قديم — نتجاهله

                    if (!response.ok) {
                        this.status = 'idle'; // الخادم سيتحقّق عند الإرسال
                        this.publish();
                        return;
                    }

                    const payload = await response.json();
                    this.status = payload.status === 'taken' ? 'taken'
                        : (payload.status === 'available' ? 'available' : 'invalid');
                } catch (error) {
                    this.status = 'idle'; // تعذّر الاتصال — نترك التحقق للخادم
                }

                this.publish();
            },
        };
    }

    function submissionForm(initial) {
        let keySeed = 0;
        const withKey = (row) => ({ _key: ++keySeed, ...row });

        return {
            maritalStatus: initial.marital_status || '',
            childrenCount: Number(initial.children_count) || 0,

            children: (initial.children || []).map((child) => withKey({
                name: child.name ?? '',
                gender: child.gender ?? 'male',
                birth_date: child.birth_date ?? '',
                id_number: child.id_number ?? '',
            })),

            courses: (initial.courses || []).map((course) => withKey({
                name: course.name ?? '',
                place: course.place ?? '',
            })),

            onMaritalChange() {
                if (this.maritalStatus !== 'married') {
                    this.childrenCount = 0;
                    this.children = [];
                    return;
                }

                // عند اختيار "متزوج" نجهّز صفاً واحداً لتسهيل البدء
                if (this.children.length === 0) {
                    this.addChild();
                }
            },

            addChild() {
                this.children.push(withKey({ name: '', gender: 'male', birth_date: '', id_number: '' }));

                if (this.children.length > this.childrenCount) {
                    this.childrenCount = this.children.length;
                }
            },

            removeChild(index) {
                this.children.splice(index, 1);
            },

            addCourse() {
                this.courses.push(withKey({ name: '', place: '' }));
            },

            removeCourse(index) {
                this.courses.splice(index, 1);
            },
        };
    }
</script>
