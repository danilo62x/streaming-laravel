@props([
    'item' => 't',          // JS expression resolving to a title object
    'showProgress' => false, // show the continue-watching bar
])
{{--
  Poster card with hover overlay + quick actions. Designed to be used inside an
  Alpine x-for over title objects; `item` is the loop variable expression.
--}}
<div class="group relative w-full" x-data="{ t: {{ $item }} }">
    <a :href="`/titulo/${t.slug}`" class="block">
        <div class="relative overflow-hidden rounded-xl bg-gray-800 shadow-theme-md ring-1 ring-white/5 transition-transform duration-300 group-hover:scale-[1.04] group-hover:ring-white/20">
            <div class="aspect-[2/3] w-full">
                <img :src="t.poster" :alt="t.name" loading="lazy" class="h-full w-full object-cover" />
            </div>
            <span class="absolute left-2 top-2 rounded-md bg-black/70 px-1.5 py-0.5 text-[10px] font-bold text-white" x-text="t.maturity"></span>

            <div class="pointer-events-none absolute inset-0 flex flex-col justify-end bg-gradient-to-t from-black/90 via-black/30 to-transparent p-3 opacity-0 transition-opacity duration-300 group-hover:opacity-100">
                <h3 class="line-clamp-2 text-sm font-semibold text-white" x-text="t.name"></h3>
                <div class="mt-1 flex items-center gap-2 text-[11px] text-white/70">
                    <span class="flex items-center gap-1 text-warning-400">
                        <x-icon name="star-filled" :size="11" /> <span x-text="$rating(t.rating)"></span>
                    </span>
                    <span>·</span>
                    <span x-text="t.year"></span>
                    <span>·</span>
                    <span x-text="t.type === 'series'
                        ? (window.stHelpers.totalEpisodes(t) + ' ' + $t('common.episodes').toLowerCase())
                        : (t.runtime ? $duration(t.runtime) : '')"></span>
                </div>
            </div>
        </div>
    </a>

    <div class="pointer-events-none absolute right-2 top-2 flex gap-1.5 opacity-0 transition-opacity duration-300 group-hover:opacity-100">
        <a :href="`/assistir/${t.slug}`"
            class="pointer-events-auto flex h-8 w-8 items-center justify-center rounded-full bg-white text-gray-900 shadow-md transition hover:scale-105"
            :aria-label="$t('home.watchNow')">
            <x-icon name="play" :size="14" />
        </a>
        <button type="button" @click="$store.watch.toggleWatchlist(t.slug)"
            class="pointer-events-auto flex h-8 w-8 items-center justify-center rounded-full border shadow-md transition hover:scale-105"
            :class="$store.watch.isInWatchlist(t.slug) ? 'border-brand-500 bg-brand-500 text-white' : 'border-white/40 bg-black/60 text-white'"
            :aria-label="$t('titleDetail.addToList')">
            <template x-if="$store.watch.isInWatchlist(t.slug)"><x-icon name="check" :size="14" /></template>
            <template x-if="!$store.watch.isInWatchlist(t.slug)"><x-icon name="plus" :size="14" /></template>
        </button>
    </div>

    @if ($showProgress)
        <template x-if="$store.watch.getProgress(t.slug)">
            <div class="mt-2 h-1 w-full overflow-hidden rounded-full bg-white/15">
                <div class="h-full rounded-full bg-brand-500" :style="`width: ${$store.watch.getProgress(t.slug).progress}%`"></div>
            </div>
        </template>
    @endif
</div>
