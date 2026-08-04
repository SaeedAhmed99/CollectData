@php $title = 'المستخدمون والصلاحيات'; @endphp

<x-layouts.admin>
    <x-slot:header>المستخدمون والصلاحيات</x-slot:header>
    <x-slot:subheader>{{ number_format($users->total()) }} حساب على لوحة التحكم</x-slot:subheader>

    @can(\App\Support\Permissions::USERS_CREATE)
        <x-slot:actions>
            <a href="{{ route('admin.users.create') }}" class="btn-gold btn-sm">
                <x-icon name="plus" class="h-4 w-4" />
                <span class="hidden sm:inline">حساب جديد</span>
            </a>
        </x-slot:actions>
    @endcan

    {{-- ============================================================ --}}
    {{-- البحث                                                        --}}
    {{-- ============================================================ --}}
    <form method="GET" action="{{ route('admin.users.index') }}" class="card mb-6">
        <div class="card-body flex flex-col gap-3 sm:flex-row sm:items-end">
            <div class="flex-1">
                <label for="q" class="form-label">بحث</label>
                <div class="relative">
                    <input type="search" id="q" name="q" value="{{ $search }}"
                           placeholder="الاسم أو البريد الإلكتروني" class="form-input pr-10">
                    <x-icon name="search" class="pointer-events-none absolute right-3 top-1/2 h-5 w-5 -translate-y-1/2 text-navy-300" />
                </div>
            </div>

            <div class="flex gap-2">
                <button type="submit" class="btn-primary">
                    <x-icon name="search" class="h-4 w-4" />
                    بحث
                </button>

                @if ($search !== '')
                    <a href="{{ route('admin.users.index') }}" class="btn-outline">
                        <x-icon name="refresh" class="h-4 w-4" />
                        إلغاء
                    </a>
                @endif
            </div>
        </div>
    </form>

    {{-- ============================================================ --}}
    {{-- القائمة                                                      --}}
    {{-- ============================================================ --}}
    <div class="card overflow-hidden">
        <div class="card-header">
            <h2 class="card-title">
                <x-icon name="users" class="h-5 w-5 text-navy-500" />
                الحسابات
                <span class="badge-navy">{{ number_format($users->total()) }}</span>
            </h2>
        </div>

        @if ($users->isEmpty())
            <div class="px-6 py-16 text-center">
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-navy-50">
                    <x-icon name="users" class="h-8 w-8 text-navy-300" />
                </div>
                <p class="mt-4 text-base font-bold text-navy-800">لا توجد نتائج مطابقة</p>
                <p class="mt-1.5 text-sm text-navy-500">جرّب تعديل كلمة البحث.</p>
            </div>
        @else
            {{-- ---------- جدول (شاشات كبيرة) ---------- --}}
            <div class="hidden overflow-x-auto lg:block">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th class="w-14">#</th>
                            <th>الاسم</th>
                            <th>البريد الإلكتروني</th>
                            <th>الرتبة</th>
                            <th>الصلاحيات</th>
                            <th>أُنشئ في</th>
                            <th class="text-center">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $row)
                            <tr>
                                <td class="text-xs font-bold text-navy-400">
                                    {{ $loop->iteration + ($users->currentPage() - 1) * $users->perPage() }}
                                </td>

                                <td>
                                    <span class="font-bold text-navy-900">{{ $row->name }}</span>
                                    @if ($row->is(auth()->user()))
                                        <span class="badge-gray mr-1">أنت</span>
                                    @endif
                                </td>

                                <td class="text-xs text-navy-600" dir="ltr">{{ $row->email }}</td>

                                <td>
                                    @if ($row->isSuperAdmin())
                                        <span class="badge-gold">
                                            <x-icon name="shield" class="h-3.5 w-3.5" />
                                            سوبر أدمن
                                        </span>
                                    @else
                                        <span class="badge-navy">مستخدم</span>
                                    @endif
                                </td>

                                <td>
                                    @if ($row->isSuperAdmin())
                                        <span class="text-xs font-semibold text-gold-700">كل الصلاحيات</span>
                                    @elseif ($row->grantedPermissions() === [])
                                        <span class="text-xs font-semibold text-red-600">لا صلاحيات</span>
                                    @else
                                        <div class="flex flex-wrap gap-1">
                                            @foreach ($row->grantedPermissions() as $ability)
                                                <span class="badge-navy text-[0.7rem]">
                                                    {{ \App\Support\Permissions::label($ability) }}
                                                </span>
                                            @endforeach
                                        </div>
                                    @endif
                                </td>

                                <td class="whitespace-nowrap text-xs text-navy-500" dir="ltr">
                                    {{ $row->created_at->format('Y/m/d') }}
                                </td>

                                <td>
                                    <div class="flex items-center justify-center gap-1.5">
                                        @if ($row->isSuperAdmin())
                                            <span class="text-xs text-navy-400">محمي</span>
                                        @else
                                            @can(\App\Support\Permissions::USERS_EDIT)
                                                <a href="{{ route('admin.users.edit', $row) }}"
                                                   class="btn-icon-edit" title="تعديل">
                                                    <x-icon name="pencil" class="h-4 w-4" />
                                                </a>
                                            @endcan

                                            @can(\App\Support\Permissions::USERS_DELETE)
                                                @unless ($row->is(auth()->user()))
                                                    <x-admin.delete-user-button :user="$row" />
                                                @endunless
                                            @endcan
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- ---------- بطاقات (جوال) ---------- --}}
            <div class="divide-y divide-navy-100 lg:hidden">
                @foreach ($users as $row)
                    <div class="p-4">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-base font-bold text-navy-900">
                                    {{ $row->name }}
                                    @if ($row->is(auth()->user()))
                                        <span class="badge-gray">أنت</span>
                                    @endif
                                </p>
                                <p class="mt-0.5 truncate text-xs text-navy-500" dir="ltr">{{ $row->email }}</p>
                            </div>

                            @if ($row->isSuperAdmin())
                                <span class="badge-gold shrink-0">
                                    <x-icon name="shield" class="h-3.5 w-3.5" />
                                    سوبر أدمن
                                </span>
                            @endif
                        </div>

                        <div class="mt-3">
                            <p class="mb-1.5 text-xs text-navy-400">الصلاحيات</p>
                            @if ($row->isSuperAdmin())
                                <span class="text-xs font-semibold text-gold-700">كل الصلاحيات</span>
                            @elseif ($row->grantedPermissions() === [])
                                <span class="text-xs font-semibold text-red-600">لا صلاحيات</span>
                            @else
                                <div class="flex flex-wrap gap-1">
                                    @foreach ($row->grantedPermissions() as $ability)
                                        <span class="badge-navy text-[0.7rem]">
                                            {{ \App\Support\Permissions::label($ability) }}
                                        </span>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        @unless ($row->isSuperAdmin())
                            <div class="mt-4 flex items-center gap-2">
                                @can(\App\Support\Permissions::USERS_EDIT)
                                    <a href="{{ route('admin.users.edit', $row) }}" class="btn-outline btn-sm flex-1">
                                        <x-icon name="pencil" class="h-4 w-4" />
                                        تعديل
                                    </a>
                                @endcan

                                @can(\App\Support\Permissions::USERS_DELETE)
                                    @unless ($row->is(auth()->user()))
                                        <x-admin.delete-user-button :user="$row" />
                                    @endunless
                                @endcan
                            </div>
                        @endunless
                    </div>
                @endforeach
            </div>

            <div class="border-t border-navy-100 bg-navy-50/40 px-5 py-4">
                {{ $users->links() }}
            </div>
        @endif
    </div>

</x-layouts.admin>
