<x-layout.consumer :pageTitle="$pageTitle">
    <div class="min-h-screen bg-gray-950 pb-16 pt-24 text-white" x-data="myListPage()">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <header class="mb-6">
                <h1 class="text-2xl font-bold sm:text-3xl" x-text="$t('myList.title')"></h1>
                <p class="mt-1 text-sm text-white/60" x-text="$t('myList.subtitle')"></p>
            </header>

            <template x-if="titles.length === 0">
                <div class="rounded-2xl border border-white/10 bg-white/[0.02]">
                    <div class="flex flex-col items-center justify-center px-6 py-16 text-center">
                        <span class="flex h-16 w-16 items-center justify-center rounded-2xl bg-white/5 text-white/40"><x-icon name="plus" :size="28" /></span>
                        <h3 class="mt-5 text-lg font-semibold text-white" x-text="$t('myList.emptyTitle')"></h3>
                        <p class="mt-1.5 max-w-sm text-sm text-white/50" x-text="$t('myList.emptyDesc')"></p>
                        <a href="{{ route('browse') }}" class="mt-6 inline-flex h-11 items-center rounded-lg bg-brand-500 px-5 text-sm font-medium text-white transition hover:bg-brand-600" x-text="$t('myList.browse')"></a>
                    </div>
                </div>
            </template>

            <div x-show="titles.length > 0" class="grid grid-cols-2 gap-3 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6">
                <template x-for="t in titles" :key="t.id">
                    <x-ui.title-card item="t" />
                </template>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function myListPage() {
            return {
                get titles() {
                    return $store.watch.watchlist
                        .map((slug) => $store.catalog.getTitle(slug))
                        .filter((t) => t && t.status === 'published');
                },
            };
        }
    </script>
    @endpush
</x-layout.consumer>
