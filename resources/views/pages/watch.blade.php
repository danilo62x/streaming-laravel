<x-layout.consumer :pageTitle="$pageTitle">
    @php($isSeries = $title['type'] === 'series')
    <div class="min-h-screen bg-gray-950 pb-16 pt-20 text-white"
        x-data="watchPage(@js($title['slug']), @js($episodeId))" x-init="ensureProgress()">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <a href="{{ route('title', $title['slug']) }}" class="mb-4 inline-flex items-center gap-1.5 text-sm text-white/60 transition hover:text-white">
                <x-icon name="chevron-left" :size="16" /> <span x-text="$t('player.back')"></span>
            </a>

            <x-ui.video-player-mock
                poster="title.backdrop"
                title="title.name"
                subtitle="subtitle"
                durationExpr="durationSeconds"
                initialProgress="initialProgress" />

            <div class="mt-5">
                <h1 class="text-xl font-bold sm:text-2xl">{{ $title['name'] }}</h1>
                <template x-if="isSeries && episode">
                    <p class="mt-1 text-sm text-white/60"
                        x-text="$t('titleDetail.season', { number: (season ? season.number : 1) }) + ' · ' + episode.number + '. ' + episode.title + ' · ' + $duration(episode.duration)"></p>
                </template>
                <p class="mt-3 max-w-3xl text-sm text-white/75" x-text="(episode && episode.synopsis) || title.synopsis"></p>
            </div>

            {{-- up next --}}
            <section class="mt-10" x-show="upNextEpisodes.length > 0 || related.length > 0">
                <h2 class="mb-3 text-lg font-bold" x-text="$t('player.upNext')"></h2>
                <div x-show="upNextEpisodes.length > 0" class="space-y-2">
                    <template x-for="ep in upNextEpisodes" :key="ep.id">
                        <a :href="`/assistir/${title.slug}?ep=${ep.id}`"
                            class="group flex gap-4 rounded-xl border border-white/10 p-3 transition hover:border-white/25 hover:bg-white/5">
                            <div class="relative aspect-video w-32 shrink-0 overflow-hidden rounded-lg bg-gray-800 sm:w-40">
                                <img :src="ep.still" :alt="ep.title" loading="lazy" class="h-full w-full object-cover" />
                                <span class="absolute inset-0 flex items-center justify-center bg-black/30 opacity-0 transition group-hover:opacity-100"><x-icon name="play-circle" :size="32" class="text-white" /></span>
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center justify-between gap-2">
                                    <h4 class="truncate text-sm font-semibold text-white" x-text="ep.number + '. ' + ep.title"></h4>
                                    <span class="shrink-0 text-xs text-white/50" x-text="$duration(ep.duration)"></span>
                                </div>
                                <p class="mt-1 line-clamp-2 text-xs text-white/60" x-text="ep.synopsis"></p>
                            </div>
                        </a>
                    </template>
                </div>
                <div x-show="upNextEpisodes.length === 0" class="grid grid-cols-2 gap-3 sm:grid-cols-3 md:grid-cols-6">
                    <template x-for="t in related" :key="t.id">
                        <x-ui.title-card item="t" />
                    </template>
                </div>
            </section>
        </div>
    </div>

    @push('scripts')
    <script>
        function watchPage(slug, epParam) {
            return {
                slug,
                isSeries: {{ $isSeries ? 'true' : 'false' }},
                get title() { return $store.catalog.getTitle(slug); },
                get progress() { return $store.watch.getProgress(slug); },
                get episodeId() { return epParam || (this.progress && this.progress.episodeId); },
                get found() { return this.episodeId ? window.stHelpers.findEpisode(this.title, this.episodeId) : undefined; },
                get episode() { return (this.found && this.found.episode) || window.stHelpers.firstEpisode(this.title); },
                get season() { return this.found && this.found.season; },
                get subtitle() {
                    if (this.isSeries && this.episode && this.season) {
                        return $t('player.season', { season: this.season.number }) + ' · ' +
                               $t('player.episode', { episode: this.episode.number }) + ' · ' + this.episode.title;
                    }
                    return this.title ? this.title.tagline : '';
                },
                get durationSeconds() {
                    return ((this.episode && this.episode.duration) || (this.title && this.title.runtime) || 90) * 60;
                },
                get initialProgress() { return this.progress ? this.progress.progress : 0; },
                get upNextEpisodes() {
                    if (!(this.isSeries && this.season)) return [];
                    const ep = this.episode;
                    return this.season.episodes.filter((e) => !ep || e.number > ep.number).slice(0, 4);
                },
                get related() { return window.stHelpers.relatedTitles(slug, 6); },
                ensureProgress() {
                    if (this.title && !this.progress) {
                        $store.watch.setProgress(slug, 8, this.episode ? this.episode.id : undefined);
                    }
                },
            };
        }
    </script>
    @endpush
</x-layout.consumer>
