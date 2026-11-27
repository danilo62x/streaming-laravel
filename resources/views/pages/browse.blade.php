<x-layout.consumer :pageTitle="$pageTitle">
    <div class="bg-gray-950 pb-16 pt-24 text-white"
        x-data="browsePage({
            query: @js($initialQuery),
            genre: @js($initialGenre),
            type: @js($initialType),
            sort: @js($initialSort ?: 'relevance'),
        })">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <header class="mb-6">
                <h1 class="text-2xl font-bold sm:text-3xl" x-text="$t('browse.title')"></h1>
                <p class="mt-1 text-sm text-white/60" x-text="$t('browse.subtitle')"></p>
            </header>

            {{-- search --}}
            <div class="mb-5 max-w-md">
                <div class="relative">
                    <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-white/50">
                        <x-icon name="search" :size="18" />
                    </span>
                    <input x-model="query" @input="page = 1" :placeholder="$t('common.searchPlaceholder')"
                        class="h-11 w-full rounded-full border border-white/15 bg-white/5 pl-11 pr-4 text-sm text-white placeholder:text-white/40 outline-none focus:border-brand-400" />
                </div>
            </div>

            {{-- filter bar --}}
            <div class="space-y-4">
                <div class="no-scrollbar flex gap-2 overflow-x-auto pb-1">
                    <button type="button" @click="genre = ''; page = 1"
                        class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full border px-3.5 py-1.5 text-sm font-medium transition"
                        :class="genre === '' ? 'border-brand-500 bg-brand-500 text-white' : 'border-themed text-body hover:border-brand-300'">
                        <span x-text="$t('common.all')"></span>
                    </button>
                    @foreach ($genres as $g)
                        <button type="button" @click="genre = '{{ $g['slug'] }}'; page = 1"
                            class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full border px-3.5 py-1.5 text-sm font-medium transition"
                            :class="genre === '{{ $g['slug'] }}' ? 'border-brand-500 bg-brand-500 text-white' : 'border-themed text-body hover:border-brand-300'">
                            <x-icon name="{{ $g['icon'] }}" :size="14" />
                            <span x-text="$t('genres.{{ $g['key'] }}')"></span>
                        </button>
                    @endforeach
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <div class="inline-flex rounded-lg border border-themed p-0.5">
                        <button type="button" @click="type = ''; page = 1" class="rounded-md px-3 py-1.5 text-sm font-medium transition" :class="type === '' ? 'bg-brand-500 text-white' : 'text-muted hover:text-body'" x-text="$t('common.all')"></button>
                        <button type="button" @click="type = 'movie'; page = 1" class="rounded-md px-3 py-1.5 text-sm font-medium transition" :class="type === 'movie' ? 'bg-brand-500 text-white' : 'text-muted hover:text-body'" x-text="$t('common.movies')"></button>
                        <button type="button" @click="type = 'series'; page = 1" class="rounded-md px-3 py-1.5 text-sm font-medium transition" :class="type === 'series' ? 'bg-brand-500 text-white' : 'text-muted hover:text-body'" x-text="$t('common.seriesPlural')"></button>
                    </div>

                    <div class="relative">
                        <select x-model="sort" @change="page = 1"
                            class="focus-ring h-10 appearance-none rounded-lg border border-themed bg-transparent pl-3 pr-9 text-sm text-body">
                            <option value="relevance" x-text="$t('browse.sort.relevance')"></option>
                            <option value="newest" x-text="$t('browse.sort.newest')"></option>
                            <option value="rating" x-text="$t('browse.sort.rating')"></option>
                            <option value="name" x-text="$t('browse.sort.name')"></option>
                        </select>
                        <span class="pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2 text-muted">
                            <x-icon name="chevron-down" :size="16" />
                        </span>
                    </div>

                    <button type="button" x-show="hasActive" @click="clearFilters()"
                        class="flex h-10 items-center gap-1.5 rounded-lg px-3 text-sm font-medium text-brand-400 transition hover:bg-brand-500/10">
                        <x-icon name="x" :size="14" /> <span x-text="$t('browse.clear')"></span>
                    </button>
                </div>
            </div>

            <p class="mt-6 text-sm text-white/50" x-text="$t('browse.results', { count: results.length })"></p>

            <template x-if="pageItems.length === 0">
                <div class="rounded-2xl border border-white/10 bg-white/[0.02]">
                    <div class="flex flex-col items-center justify-center px-6 py-16 text-center">
                        <span class="flex h-16 w-16 items-center justify-center rounded-2xl bg-white/5 text-white/40"><x-icon name="film" :size="28" /></span>
                        <h3 class="mt-5 text-lg font-semibold text-white" x-text="$t('browse.emptyTitle')"></h3>
                        <p class="mt-1.5 max-w-sm text-sm text-white/50" x-text="$t('browse.emptyDesc')"></p>
                    </div>
                </div>
            </template>

            <div x-show="pageItems.length > 0" class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6">
                <template x-for="t in pageItems" :key="t.id">
                    <x-ui.title-card item="t" />
                </template>
            </div>

            {{-- pagination --}}
            <div x-show="totalPages > 1" class="mt-10 flex items-center justify-center gap-1">
                <button type="button" @click="goTo(page - 1)" :disabled="page <= 1"
                    class="flex h-10 items-center gap-1 rounded-lg border border-themed px-3 text-sm text-body disabled:opacity-40">
                    <x-icon name="chevron-left" :size="16" /> <span x-text="$t('common.previous')"></span>
                </button>
                <template x-for="p in pageNumbers" :key="p">
                    <button type="button" @click="goTo(p)"
                        class="flex h-10 w-10 items-center justify-center rounded-lg border text-sm font-medium"
                        :class="p === page ? 'border-brand-500 bg-brand-500 text-white' : 'border-themed text-body hover:border-brand-300'"
                        x-text="p"></button>
                </template>
                <button type="button" @click="goTo(page + 1)" :disabled="page >= totalPages"
                    class="flex h-10 items-center gap-1 rounded-lg border border-themed px-3 text-sm text-body disabled:opacity-40">
                    <span x-text="$t('common.next')"></span> <x-icon name="chevron-right" :size="16" />
                </button>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function browsePage(initial) {
            const PER_PAGE = 18;
            return {
                query: initial.query || '',
                genre: initial.genre || '',
                type: initial.type || '',
                sort: initial.sort || 'relevance',
                page: 1,
                get hasActive() {
                    return Boolean(this.query || this.genre || this.type || this.sort !== 'relevance');
                },
                get results() {
                    const filtered = window.stHelpers.filterTitles($store.catalog.titles, {
                        query: this.query, genre: this.genre, type: this.type, publishedOnly: true,
                    });
                    return window.stHelpers.sortTitles(filtered, this.sort);
                },
                get totalPages() { return Math.ceil(this.results.length / PER_PAGE); },
                get pageItems() {
                    const p = Math.min(this.page, this.totalPages || 1);
                    return window.stHelpers.paginate(this.results, p, PER_PAGE);
                },
                get pageNumbers() {
                    const pages = [];
                    for (let i = 1; i <= this.totalPages; i++) {
                        if (i === 1 || i === this.totalPages || (i >= this.page - 1 && i <= this.page + 1)) pages.push(i);
                        else if (pages[pages.length - 1] !== '…') pages.push('…');
                    }
                    return pages.filter((p) => p !== '…');
                },
                goTo(p) { if (p < 1 || p > this.totalPages) return; this.page = p; },
                clearFilters() { this.query = ''; this.genre = ''; this.type = ''; this.sort = 'relevance'; this.page = 1; },
            };
        }
    </script>
    @endpush
</x-layout.consumer>
