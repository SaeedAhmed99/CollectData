{{--
    مُحدِّد الصلاحيات — مشترك بين إنشاء وتعديل الحساب.
    المتوقّع: $groups (من Permissions::groups())، $selected (مصفوفة المفاتيح المُختارة).

    الصلاحيات التي لا يملكها المستخدم الحالي تُعرض معطّلة، لأن الخادم
    يرفض منح صلاحية لا يملكها المانح (راجع UserRequest).
--}}

@php $actor = auth()->user(); @endphp

<div x-data="{
        selected: @js(array_values($selected ?? [])),
        toggleGroup(keys, on) {
            keys.forEach((key) => {
                const index = this.selected.indexOf(key);
                if (on && index === -1) this.selected.push(key);
                if (!on && index !== -1) this.selected.splice(index, 1);
            });
        },
        groupState(keys) {
            const on = keys.filter((key) => this.selected.includes(key)).length;
            return on === 0 ? 'none' : (on === keys.length ? 'all' : 'some');
        },
     }"
     class="space-y-4">

    {{-- ملخّص العدد --}}
    <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl2 border border-navy-100 bg-navy-50/60 px-4 py-3">
        <p class="flex items-center gap-2 text-sm font-semibold text-navy-700">
            <x-icon name="shield" class="h-4 w-4 text-gold-600" />
            الصلاحيات المُحدَّدة:
            <span class="badge-navy" x-text="selected.length + ' من {{ count(\App\Support\Permissions::all()) }}'"></span>
        </p>

        <button type="button"
                @click="selected = []"
                class="btn-ghost btn-sm"
                x-show="selected.length > 0" x-cloak>
            <x-icon name="x-mark" class="h-4 w-4" />
            إلغاء تحديد الكل
        </button>
    </div>

    @foreach ($groups as $groupKey => $group)
        @php
            $groupAbilities = array_keys($group['abilities']);
            $allowedInGroup = array_values(array_filter($groupAbilities, fn ($a) => $actor->hasPermission($a)));
        @endphp

        <div class="card overflow-hidden">
            <div class="card-header bg-navy-50/40">
                <h3 class="card-title text-sm">
                    <x-icon :name="$group['icon']" class="h-5 w-5 text-navy-500" />
                    {{ $group['label'] }}
                </h3>

                @if ($allowedInGroup !== [])
                    <label class="flex cursor-pointer select-none items-center gap-2 text-xs font-semibold text-navy-600">
                        <input type="checkbox"
                               x-bind:checked="groupState(@js($allowedInGroup)) === 'all'"
                               @change="toggleGroup(@js($allowedInGroup), $event.target.checked)"
                               class="h-4 w-4 rounded border-navy-300 text-navy-800 focus:ring-gold-400">
                        تحديد الكل
                    </label>
                @endif
            </div>

            <div class="divide-y divide-navy-50">
                @foreach ($group['abilities'] as $ability => $meta)
                    @php $locked = ! $actor->hasPermission($ability); @endphp

                    <label class="flex items-start gap-3 px-5 py-3.5 transition
                                  {{ $locked ? 'cursor-not-allowed bg-navy-50/40' : 'cursor-pointer hover:bg-gold-50/40' }}">
                        <input type="checkbox"
                               name="permissions[]"
                               value="{{ $ability }}"
                               x-model="selected"
                               @disabled($locked)
                               class="mt-0.5 h-4 w-4 shrink-0 rounded border-navy-300 text-navy-800
                                      focus:ring-gold-400 disabled:cursor-not-allowed disabled:opacity-50">

                        <span class="min-w-0 flex-1">
                            <span class="block text-sm font-bold {{ $locked ? 'text-navy-400' : 'text-navy-900' }}">
                                {{ $meta['label'] }}
                                @if ($locked)
                                    <span class="badge-gray mr-1">لا تملكها</span>
                                @endif
                            </span>
                            <span class="mt-0.5 block text-xs leading-relaxed text-navy-500">
                                {{ $meta['description'] }}
                            </span>
                        </span>
                    </label>
                @endforeach
            </div>
        </div>
    @endforeach

    @error('permissions')
        <p class="form-error">{{ $message }}</p>
    @enderror

    @foreach ($errors->get('permissions.*') as $messages)
        @foreach ($messages as $message)
            <p class="form-error">{{ $message }}</p>
        @endforeach
    @endforeach
</div>
