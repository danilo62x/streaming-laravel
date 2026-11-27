@php($currentUser = session('user'))
{{--
  OTT-style top navigation: transparent while at the top of a page that has a
  hero, turning into a solid surface once the user scrolls.
--}}
<header x-data="{
        scrolled: false,
        searchOpen: false,
        menuOpen: false,
        query: '',
        overHero: {{ request()->routeIs('home') || request()->routeIs('title') ? 'true' : 'false' }},
        get solid() { return this.scrolled || !this.overHero; },
        submitSearch() {
            const q = this.query.trim();
            if (q) window.location.href = '/browse?q=' + encodeURIComponent(q);
            this.searchOpen = false;
        },
    }"
    x-init="scrolled = window.scrollY > 24"
    @scroll.window="scrolled = window.scrollY > 24"
    class="fixed top-0 z-40 w-full transition-colors duration-300"
    :class="solid ? 'border-b border-white/10 bg-gray-950/85 backdrop-blur-md' : 'bg-gradient-to-b from-black/70 to-transparent'">
    <div class="mx-auto flex h-16 max-w-7xl items-center gap-3 px-4 text-white sm:px-6 lg:px-8">
        <a href="{{ route('home') }}" class="flex items-center gap-2.5">
            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-brand-500 text-white shadow-theme-md">
                <x-icon name="play" :size="18" />
            </span>
            <span class="text-lg font-bold tracking-tight" x-text="$t('brand')"></span>
        </a>

        <nav class="ml-4 hidden items-center gap-1 lg:flex">
            <a href="{{ route('home') }}" class="rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('home') ? 'text-white' : 'text-white/70 hover:text-white' }}" x-text="$t('nav.home')"></a>
            <a href="{{ route('browse') }}" class="rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('browse') ? 'text-white' : 'text-white/70 hover:text-white' }}" x-text="$t('nav.browse')"></a>
            <a href="{{ route('my-list') }}" class="rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('my-list') ? 'text-white' : 'text-white/70 hover:text-white' }}" x-text="$t('nav.myList')"></a>
            <a href="{{ route('plans') }}" class="rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('plans') ? 'text-white' : 'text-white/70 hover:text-white' }}" x-text="$t('nav.plans')"></a>
        </nav>

        <div class="ml-auto flex items-center gap-1 sm:gap-2">
            <form @submit.prevent="submitSearch()" class="hidden items-center sm:flex">
                <div class="flex items-center overflow-hidden rounded-full transition-all"
                    :class="searchOpen ? 'w-56 border border-white/30 bg-black/40 px-3' : 'w-10'">
                    <button type="button" @click="searchOpen = !searchOpen; $nextTick(() => searchOpen && $refs.searchInput.focus())"
                        class="flex h-10 w-10 shrink-0 items-center justify-center text-white/80 hover:text-white" :aria-label="$t('common.search')">
                        <x-icon name="search" :size="18" />
                    </button>
                    <input x-ref="searchInput" x-show="searchOpen" x-model="query" :placeholder="$t('common.searchPlaceholder')"
                        class="h-10 w-full bg-transparent text-sm text-white placeholder:text-white/50 outline-none" />
                </div>
            </form>

            <button type="button" @click="$store.ui.toggleDarkMode()" :aria-label="$t('common.theme')"
                class="flex h-10 w-10 items-center justify-center rounded-full text-white/80 transition hover:bg-white/10 hover:text-white">
                <template x-if="$store.ui.darkMode"><x-icon name="sun" :size="18" /></template>
                <template x-if="!$store.ui.darkMode"><x-icon name="moon" :size="18" /></template>
            </button>

            <div class="relative" @click.outside="open = false" x-data="{ open: false }">
                <button type="button" @click="open = !open" aria-label="Language" :title="$store.ui.currentLanguage.label"
                    class="flex h-10 w-10 items-center justify-center rounded-full text-base text-white/80 transition hover:bg-white/10 hover:text-white">
                    <span aria-hidden x-text="$store.ui.currentLanguage.flag"></span>
                </button>
                <div x-show="open" x-transition x-cloak class="surface-card absolute right-0 mt-3 w-44 rounded-xl border py-1 shadow-theme-lg">
                    <template x-for="lang in $store.ui.languages" :key="lang.code">
                        <button type="button" @click="$store.ui.setLang(lang.code); open = false"
                            class="flex w-full items-center gap-2 px-4 py-2 text-sm hover:bg-gray-50 dark:hover:bg-gray-800"
                            :class="lang.code === $store.ui.lang ? 'font-medium text-brand-600' : 'text-body'">
                            <span aria-hidden x-text="lang.flag"></span>
                            <span x-text="lang.label"></span>
                            <template x-if="lang.code === $store.ui.lang"><x-icon name="check" :size="14" class="ml-auto" /></template>
                        </button>
                    </template>
                </div>
            </div>

            @if ($currentUser)
                <div class="relative" @click.outside="menuOpen = false">
                    <button type="button" @click="menuOpen = !menuOpen" class="ml-1 flex items-center gap-2">
                        <span class="flex h-9 w-9 items-center justify-center overflow-hidden rounded-full bg-brand-500 text-xs font-bold text-white">
                            <template x-if="$store.auth.user?.avatar"><img :src="$store.auth.user.avatar" :alt="$store.auth.user?.name || ''" class="h-full w-full object-cover" /></template>
                            <template x-if="!$store.auth.user?.avatar"><span x-text="($store.auth.user?.name || 'U').charAt(0).toUpperCase()"></span></template>
                        </span>
                        <x-icon name="chevron-down" :size="16" class="hidden text-white/70 sm:block" />
                    </button>
                    <div x-show="menuOpen" x-transition x-cloak class="surface-card absolute right-0 mt-3 w-52 rounded-xl border py-1 shadow-theme-lg">
                        <div class="border-b border-themed px-4 py-3">
                            <p class="text-sm font-medium text-heading" x-text="$store.auth.user?.name"></p>
                            <p class="truncate text-xs text-muted" x-text="$store.auth.user?.email"></p>
                        </div>
                        <a href="{{ route('dashboard') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-body hover:bg-gray-50 dark:hover:bg-gray-800">
                            <x-icon name="dashboard" :size="16" /> <span x-text="$t('nav.manage')"></span>
                        </a>
                        <a href="{{ route('my-list') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-body hover:bg-gray-50 dark:hover:bg-gray-800">
                            <x-icon name="plus" :size="16" /> <span x-text="$t('nav.myList')"></span>
                        </a>
                        <form method="POST" action="{{ route('logout') }}" @submit="$store.auth.logout()">
                            @csrf
                            <button type="submit" class="flex w-full items-center gap-2 border-t border-themed px-4 py-2 text-sm text-error-600 hover:bg-error-50 dark:hover:bg-error-500/10">
                                <x-icon name="logout" :size="16" /> <span x-text="$t('nav.logout')"></span>
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}" class="hidden h-10 items-center rounded-lg px-3 text-sm font-medium text-white/80 transition hover:text-white sm:flex" x-text="$t('nav.login')"></a>
                <a href="{{ route('register') }}" class="flex h-10 items-center rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600" x-text="$t('nav.register')"></a>
            @endif
        </div>
    </div>
</header>
