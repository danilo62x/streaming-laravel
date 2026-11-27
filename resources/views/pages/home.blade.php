<x-layout.consumer :pageTitle="$pageTitle">
    <div class="bg-gray-950 pb-16" x-data="homePage()">
        {{-- Hero banner — featured title --}}
        <section class="relative min-h-[78vh] w-full" x-show="featured" x-cloak>
            <img :src="featured?.backdrop" :alt="featured?.name" class="absolute inset-0 h-full w-full object-cover" />
            <div class="absolute inset-0 bg-gradient-to-r from-gray-950 via-gray-950/70 to-transparent"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-gray-950 via-gray-950/10 to-gray-950/40"></div>

            <div class="relative mx-auto flex min-h-[78vh] max-w-7xl flex-col justify-end px-4 pb-16 pt-28 sm:px-6 lg:px-8">
                <div class="max-w-2xl">
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-brand-500/90 px-3 py-1 text-xs font-semibold text-white">
                        <template x-if="featured?.type === 'series'"><x-icon name="tv" :size="12" /></template>
                        <template x-if="featured?.type !== 'series'"><x-icon name="film" :size="12" /></template>
                        <span x-text="$t('home.featuredBadge')"></span>
                    </span>

                    <h1 class="mt-4 text-4xl font-extrabold leading-tight text-white sm:text-5xl lg:text-6xl" x-text="featured?.name"></h1>
                    <p class="mt-3 text-base italic text-white/70 sm:text-lg" x-text="featured?.tagline"></p>

                    <div class="mt-4 flex flex-wrap items-center gap-3 text-sm text-white/80">
                        <span class="flex items-center gap-1 font-semibold text-warning-400">
                            <x-icon name="star-filled" :size="15" /> <span x-text="$rating(featured?.rating || 0)"></span>
                        </span>
                        <span x-text="featured?.year"></span>
                        <span class="rounded border border-white/30 px-1.5 text-xs" x-text="featured?.maturity"></span>
                        <span x-text="heroMeta"></span>
                        <span class="capitalize" x-text="(featured?.genres || []).map(g => $t('genres.' + window.stHelpers.genreKey(g))).join(' · ')"></span>
                    </div>

                    <p class="mt-4 line-clamp-3 max-w-xl text-sm text-white/80 sm:text-base" x-text="featured?.synopsis"></p>

                    <div class="mt-7 flex flex-wrap gap-3">
                        <a :href="`/assistir/${featured?.slug}`" class="flex h-12 items-center gap-2 rounded-lg bg-white px-7 text-base font-semibold text-gray-900 transition hover:bg-white/90">
                            <x-icon name="play" :size="20" /> <span x-text="$t('home.watchNow')"></span>
                        </a>
                        <button type="button"
                            @click="const added = $store.watch.toggleWatchlist(featured.slug); $store.ui.notifySuccess($t(added ? 'titleDetail.addedToList' : 'titleDetail.removedFromList'))"
                            class="flex h-12 items-center gap-2 rounded-lg bg-white/15 px-6 text-base font-semibold text-white backdrop-blur transition hover:bg-white/25">
                            <template x-if="$store.watch.isInWatchlist(featured?.slug)"><x-icon name="check" :size="20" /></template>
                            <template x-if="!$store.watch.isInWatchlist(featured?.slug)"><x-icon name="plus" :size="20" /></template>
                            <span x-text="$t('titleDetail.addToList')"></span>
                        </a>
                        <a :href="`/titulo/${featured?.slug}`" class="flex h-12 items-center gap-2 rounded-lg border border-white/30 px-6 text-base font-semibold text-white transition hover:bg-white/10">
                            <x-icon name="info" :size="20" /> <span x-text="$t('home.moreInfo')"></span>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        {{-- Carousels --}}
        <div class="relative z-10 -mt-12 space-y-10">
            <x-ui.content-row titlesExpr="continueTitles" heading="$t('home.continueWatching')" :showProgress="true" />
            <x-ui.content-row titlesExpr="trending" heading="$t('home.trending')" href="/browse" />
            <x-ui.content-row titlesExpr="releases" heading="$t('home.newReleases')" href="/browse?sort=newest" />
            <x-ui.content-row titlesExpr="rated" heading="$t('home.topRated')" href="/browse?sort=rating" />
            <template x-for="row in rows" :key="row.slug">
                <section class="group/row relative" x-show="row.titles.length > 0">
                    <div class="mb-3 flex items-center justify-between px-4 sm:px-6 lg:px-8">
                        <h2 class="text-lg font-bold text-white sm:text-xl" x-text="$t('genres.' + row.key)"></h2>
                        <a :href="`/browse?genre=${row.slug}`" class="flex items-center gap-1 text-sm font-medium text-white/60 transition hover:text-white">
                            <span x-text="$t('common.viewAll')"></span> <x-icon name="chevron-right" :size="14" />
                        </a>
                    </div>
                    <div class="relative">
                        <div class="no-scrollbar flex gap-3 overflow-x-auto scroll-smooth px-4 pb-2 sm:px-6 lg:px-8">
                            <template x-for="t in row.titles" :key="t.id">
                                <div class="w-32 shrink-0 sm:w-36 md:w-40 lg:w-44">
                                    <x-ui.title-card item="t" />
                                </div>
                            </template>
                        </div>
                    </div>
                </section>
            </template>
        </div>
    </div>

    @push('scripts')
    <script>
        function homePage() {
            return {
                get featured() { return window.stHelpers.featuredTitle(); },
                get trending() { return window.stHelpers.trendingTitles(); },
                get releases() { return window.stHelpers.newReleases(); },
                get rated() { return window.stHelpers.topRated(); },
                get rows() { return window.stHelpers.byGenreRows(); },
                get continueTitles() {
                    return $store.watch.continueWatching()
                        .map((slug) => $store.catalog.getTitle(slug))
                        .filter((t) => t && t.status === 'published');
                },
                get heroMeta() {
                    const t = this.featured;
                    if (!t) return '';
                    if (t.type === 'movie' && t.runtime) return $duration(t.runtime);
                    return window.stHelpers.totalEpisodes(t) + ' ' + $t('common.episodes').toLowerCase();
                },
            };
        }
    </script>
    @endpush
</x-layout.consumer>
