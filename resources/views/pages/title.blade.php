<x-layout.consumer :pageTitle="$pageTitle">
    @php($isSeries = $title['type'] === 'series')
    @php($seasonCount = $isSeries && $title['seasons'] ? count($title['seasons']) : 0)
    <div class="bg-gray-950 pb-16 text-white" x-data="titlePage(@js($title['slug']))">
        {{-- backdrop hero --}}
        <div class="relative min-h-[60vh] w-full">
            <img src="{{ $title['backdrop'] }}" alt="{{ $title['name'] }}" class="absolute inset-0 h-full w-full object-cover" />
            <div class="absolute inset-0 bg-gradient-to-t from-gray-950 via-gray-950/60 to-gray-950/30"></div>
            <div class="relative mx-auto flex min-h-[60vh] max-w-7xl flex-col justify-end px-4 pb-10 pt-28 sm:px-6 lg:px-8">
                <div class="flex flex-col gap-6 md:flex-row md:items-end">
                    <img src="{{ $title['poster'] }}" alt="{{ $title['name'] }}" class="hidden w-40 shrink-0 rounded-xl shadow-theme-xl ring-1 ring-white/10 md:block" />
                    <div class="max-w-2xl">
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-white/15 px-3 py-1 text-xs font-semibold backdrop-blur">
                            <x-icon name="{{ $isSeries ? 'tv' : 'film' }}" :size="12" />
                            <span x-text="$t('{{ $isSeries ? 'common.series' : 'common.movie' }}')"></span>
                        </span>
                        <h1 class="mt-3 text-3xl font-extrabold sm:text-5xl">{{ $title['name'] }}</h1>
                        <p class="mt-2 text-base italic text-white/70">{{ $title['tagline'] }}</p>
                        <div class="mt-3 flex flex-wrap items-center gap-3 text-sm text-white/80">
                            <span class="flex items-center gap-1 font-semibold text-warning-400">
                                <x-icon name="star-filled" :size="15" /> {{ number_format($title['rating'], 1) }}
                            </span>
                            <span>{{ $title['year'] }}</span>
                            <span class="rounded border border-white/30 px-1.5 text-xs">{{ $title['maturity'] }}</span>
                            <span x-text="meta"></span>
                        </div>

                        <div class="mt-6 flex flex-wrap gap-3">
                            <a href="{{ route('watch', $title['slug']) }}" class="flex h-12 items-center gap-2 rounded-lg bg-white px-7 text-base font-semibold text-gray-900 transition hover:bg-white/90">
                                <x-icon name="play" :size="20" />
                                <span x-text="(progress && progress.progress > 0) ? $t('titleDetail.resume') : $t('titleDetail.watch')"></span>
                            </a>
                            <button type="button"
                                @click="const added = $store.watch.toggleWatchlist(slug); $store.ui.notifySuccess($t(added ? 'titleDetail.addedToList' : 'titleDetail.removedFromList'))"
                                class="flex h-12 items-center gap-2 rounded-lg bg-white/15 px-6 text-base font-semibold backdrop-blur transition hover:bg-white/25">
                                <template x-if="inList"><x-icon name="check" :size="20" /></template>
                                <template x-if="!inList"><x-icon name="plus" :size="20" /></template>
                                <span x-text="inList ? $t('titleDetail.inList') : $t('titleDetail.addToList')"></span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- body --}}
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <section class="mt-8">
                <h2 class="text-lg font-bold" x-text="$t('titleDetail.synopsis')"></h2>
                <p class="mt-2 max-w-3xl text-sm leading-relaxed text-white/75">{{ $title['synopsis'] }}</p>
            </section>

            <section class="mt-8">
                {{-- tabs --}}
                <div class="flex flex-wrap gap-2 border-b border-white/10">
                    @if ($isSeries && $seasonCount)
                        <button type="button" @click="tab = 'episodes'" class="flex items-center gap-2 border-b-2 px-4 py-2.5 text-sm font-medium transition" :class="tab === 'episodes' ? 'border-brand-500 text-white' : 'border-transparent text-white/60 hover:text-white'">
                            <x-icon name="tv" :size="16" /> <span x-text="$t('titleDetail.seasonsTab')"></span>
                        </button>
                    @endif
                    <button type="button" @click="tab = 'details'" class="flex items-center gap-2 border-b-2 px-4 py-2.5 text-sm font-medium transition" :class="tab === 'details' ? 'border-brand-500 text-white' : 'border-transparent text-white/60 hover:text-white'">
                        <x-icon name="info" :size="16" /> <span x-text="$t('titleDetail.detailsTab')"></span>
                    </button>
                    <button type="button" x-show="related.length" @click="tab = 'related'" class="flex items-center gap-2 border-b-2 px-4 py-2.5 text-sm font-medium transition" :class="tab === 'related' ? 'border-brand-500 text-white' : 'border-transparent text-white/60 hover:text-white'">
                        <x-icon name="film" :size="16" /> <span x-text="$t('titleDetail.relatedTab')"></span>
                    </button>
                </div>

                <div class="mt-6">
                    @if ($isSeries && $seasonCount)
                        <div x-show="tab === 'episodes'" class="space-y-4">
                            @if ($seasonCount > 1)
                                <div class="flex flex-wrap gap-2">
                                    @foreach ($title['seasons'] as $i => $s)
                                        <button type="button" @click="seasonIdx = {{ $i }}"
                                            class="rounded-lg px-3 py-1.5 text-sm font-medium transition"
                                            :class="seasonIdx === {{ $i }} ? 'bg-brand-500 text-white' : 'border border-white/15 text-white/70 hover:text-white'"
                                            x-text="$t('titleDetail.season', { number: {{ $s['number'] }} })"></button>
                                    @endforeach
                                </div>
                            @endif
                            <div class="space-y-2">
                                @foreach ($title['seasons'] as $i => $s)
                                    <div x-show="seasonIdx === {{ $i }}" class="space-y-2">
                                        @foreach ($s['episodes'] as $ep)
                                            <x-ui.episode-row :episode="$ep" :titleSlug="$title['slug']" />
                                        @endforeach
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div x-show="tab === 'details'">
                        <dl class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <dt class="text-xs uppercase tracking-wider text-white/40" x-text="$t('titleDetail.director')"></dt>
                                <dd class="mt-1 text-sm text-white/90">{{ $title['director'] }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs uppercase tracking-wider text-white/40" x-text="$t('titleDetail.cast')"></dt>
                                <dd class="mt-1 text-sm text-white/90">{{ implode(', ', $title['cast']) ?: '—' }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs uppercase tracking-wider text-white/40" x-text="$t('titleDetail.genresLabel')"></dt>
                                <dd class="mt-1 text-sm text-white/90" x-text="@js($title['genres']).map(g => $t('genres.' + window.stHelpers.genreKey(g))).join(', ')"></dd>
                            </div>
                            <div>
                                <dt class="text-xs uppercase tracking-wider text-white/40" x-text="$t('common.year')"></dt>
                                <dd class="mt-1 text-sm text-white/90">{{ $title['year'] }}</dd>
                            </div>
                        </dl>
                    </div>

                    <div x-show="tab === 'related'" class="grid grid-cols-2 gap-3 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6">
                        <template x-for="t in related" :key="t.id">
                            <x-ui.title-card item="t" />
                        </template>
                    </div>
                </div>
            </section>
        </div>
    </div>

    @push('scripts')
    <script>
        function titlePage(slug) {
            return {
                slug,
                tab: '{{ $isSeries && $seasonCount ? 'episodes' : 'details' }}',
                seasonIdx: 0,
                get inList() { return $store.watch.isInWatchlist(this.slug); },
                get progress() { return $store.watch.getProgress(this.slug); },
                get related() { return window.stHelpers.relatedTitles(this.slug); },
                get meta() {
                    const t = $store.catalog.getTitle(this.slug);
                    if (!t) return '';
                    if (t.type === 'movie' && t.runtime) return $duration(t.runtime);
                    return $t('common.season', { count: t.seasons ? t.seasons.length : 0 });
                },
            };
        }
    </script>
    @endpush
</x-layout.consumer>
