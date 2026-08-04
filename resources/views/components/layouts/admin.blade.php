<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    @include('partials.head')
</head>
<body class="bg-sand-50">

<div x-data="{ sidebarOpen: false }" class="min-h-screen">

    {{-- ========================================================== --}}
    {{-- طبقة تعتيم للجوال                                          --}}
    {{-- ========================================================== --}}
    <div x-show="sidebarOpen" x-transition.opacity
         @click="sidebarOpen = false"
         class="fixed inset-0 z-30 bg-navy-950/60 backdrop-blur-sm lg:hidden"
         x-cloak></div>

    {{-- ========================================================== --}}
    {{-- السايدبار                                                  --}}
    {{-- ========================================================== --}}
    {{--
        الحالة المغلقة على الجوال مضبوطة بـ CSS وحده (translate-x-full) حتى لا
        يغطّي السايدبار الشاشة في اللحظات التي تسبق تهيئة Alpine.
        عند الفتح يضيف Alpine ‎!translate-x-0‎ فيتجاوز الحالة المغلقة،
        و lg:translate-x-0 يُبقيه ظاهراً دائماً على الشاشات الكبيرة.
    --}}
    <aside class="bg-arabesque fixed inset-y-0 right-0 z-40 flex w-72 flex-col
                  translate-x-full transition-transform duration-300 lg:translate-x-0"
           x-bind:class="{ '!translate-x-0': sidebarOpen }">

        {{-- ترويسة السايدبار --}}
        <div class="relative flex items-center gap-3 px-5 py-5">
            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-gold-500/40 bg-gold-500/10">
                <x-icon name="shield" class="h-6 w-6 text-gold-400" />
            </div>
            <div class="min-w-0 flex-1">
                <p class="font-display truncate text-sm font-bold text-white">لوحة الإدارة</p>
                <p class="truncate text-xs text-navy-300">البيانات الذاتية</p>
            </div>

            {{-- إغلاق (جوال) --}}
            <button type="button" @click="sidebarOpen = false"
                    class="rounded-lg p-1.5 text-navy-300 transition hover:bg-white/10 hover:text-white lg:hidden"
                    aria-label="إغلاق القائمة">
                <x-icon name="x-mark" class="h-5 w-5" />
            </button>
        </div>

        <div class="divider-gold mx-5 rounded-full opacity-60"></div>

        {{-- روابط التنقّل --}}
        <nav class="flex-1 space-y-1.5 overflow-y-auto px-4 py-5">
            <p class="px-3.5 pb-2 text-[0.7rem] font-bold tracking-wider text-navy-400">القائمة الرئيسية</p>

            @can(\App\Support\Permissions::SUBMISSIONS_VIEW)
                <a href="{{ route('admin.submissions.index') }}"
                   class="sidebar-link {{ request()->routeIs('admin.submissions.*') ? 'sidebar-link-active' : '' }}">
                    <x-icon name="table" class="h-5 w-5 shrink-0" />
                    <span class="flex-1">سجلات البيانات</span>
                    @if (($submissionsTotal ?? 0) > 0)
                        <span class="rounded-full px-2 py-0.5 text-xs font-bold
                                     {{ request()->routeIs('admin.submissions.*') ? 'bg-navy-950/15 text-navy-950' : 'bg-white/15 text-white' }}">
                            {{ $submissionsTotal }}
                        </span>
                    @endif
                </a>
            @endcan

            @can(\App\Support\Permissions::USERS_VIEW)
                <a href="{{ route('admin.users.index') }}"
                   class="sidebar-link {{ request()->routeIs('admin.users.*') ? 'sidebar-link-active' : '' }}">
                    <x-icon name="users" class="h-5 w-5 shrink-0" />
                    <span class="flex-1">المستخدمون والصلاحيات</span>
                    @if (($usersTotal ?? 0) > 0)
                        <span class="rounded-full px-2 py-0.5 text-xs font-bold
                                     {{ request()->routeIs('admin.users.*') ? 'bg-navy-950/15 text-navy-950' : 'bg-white/15 text-white' }}">
                            {{ $usersTotal }}
                        </span>
                    @endif
                </a>
            @endcan

            <a href="{{ route('form.create') }}" target="_blank" class="sidebar-link">
                <x-icon name="document" class="h-5 w-5 shrink-0" />
                <span class="flex-1">فتح نموذج التعبئة</span>
                <x-icon name="arrow-left" class="h-4 w-4 shrink-0 opacity-50" />
            </a>
        </nav>

        {{-- بطاقة المستخدم + خروج --}}
        <div class="border-t border-white/10 p-4">
            <div class="mb-3 flex items-center gap-3 rounded-xl bg-white/5 px-3 py-2.5">
                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-gold-500 text-sm font-bold text-navy-950">
                    {{ mb_substr(auth()->user()->name, 0, 1) }}
                </div>
                <div class="min-w-0 flex-1">
                    <p class="truncate text-sm font-bold text-white">{{ auth()->user()->name }}</p>
                    @if (auth()->user()->isSuperAdmin())
                        <p class="mt-0.5 flex items-center gap-1 text-xs font-bold text-gold-400">
                            <x-icon name="shield" class="h-3.5 w-3.5" />
                            سوبر أدمن
                        </p>
                    @else
                        <p class="truncate text-xs text-navy-300" dir="ltr">{{ auth()->user()->email }}</p>
                    @endif
                </div>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="flex w-full items-center justify-center gap-2 rounded-lg border border-red-400/30 bg-red-500/10 px-3 py-2.5
                               text-sm font-semibold text-red-300 transition hover:bg-red-500/20 hover:text-red-200">
                    <x-icon name="logout" class="h-4 w-4" />
                    تسجيل الخروج
                </button>
            </form>
        </div>
    </aside>

    {{-- ========================================================== --}}
    {{-- المحتوى                                                    --}}
    {{-- ========================================================== --}}
    <div class="lg:mr-72">

        {{-- الشريط العلوي --}}
        <header class="sticky top-0 z-20 border-b border-navy-100 bg-white/85 backdrop-blur-md">
            <div class="flex items-center gap-3 px-4 py-3.5 sm:px-6">
                {{-- زر القائمة (جوال) --}}
                <button type="button" @click="sidebarOpen = true"
                        class="rounded-lg border border-navy-200 p-2 text-navy-700 transition hover:bg-navy-50 lg:hidden"
                        aria-label="فتح القائمة">
                    <x-icon name="menu" class="h-5 w-5" />
                </button>

                <div class="min-w-0 flex-1">
                    <h1 class="font-display truncate text-base font-bold text-navy-900 sm:text-lg">
                        {{ $header ?? 'لوحة التحكم' }}
                    </h1>
                    @isset($subheader)
                        <p class="mt-0.5 truncate text-xs text-navy-500">{{ $subheader }}</p>
                    @endisset
                </div>

                @isset($actions)
                    <div class="flex shrink-0 items-center gap-2">
                        {{ $actions }}
                    </div>
                @endisset
            </div>
        </header>

        {{-- الجسم --}}
        <main class="px-4 py-6 sm:px-6 sm:py-8">
            <x-flash />
            {{ $slot }}
        </main>
    </div>
</div>

</body>
</html>
