@props([
    'titlesExpr' => '[]',   // JS expression resolving to an array of titles
    'heading' => '',         // JS expression for the row title (already a string expr)
    'href' => null,          // optional "see all" URL
    'showProgress' => false,
])
{{-- Horizontally-scrolling carousel of title cards with arrow controls. --}}
<section class="group/row relative" x-data="{ titles: {{ $titlesExpr }} }" x-show="titles.length > 0">
    <div class="mb-3 flex items-center justify-between px-4 sm:px-6 lg:px-8">
        <h2 class="text-lg font-bold text-white sm:text-xl" x-text="{{ $heading }}"></h2>
        @if ($href)
            <a href="{{ $href }}" class="flex items-center gap-1 text-sm font-medium text-white/60 transition hover:text-white">
                <span x-text="$t('common.viewAll')"></span> <x-icon name="chevron-right" :size="14" />
            </a>
        @endif
    </div>

    <div class="relative">
        <button type="button" @click="$refs.scroller.scrollBy({ left: -$refs.scroller.clientWidth * 0.8, behavior: 'smooth' })"
            class="absolute left-0 top-0 z-10 hidden h-full w-12 items-center justify-center bg-gradient-to-r from-gray-950 to-transparent text-white opacity-0 transition-opacity hover:opacity-100 group-hover/row:opacity-100 lg:flex"
            aria-label="Scroll left">
            <x-icon name="chevron-left" :size="28" />
        </button>

        <div x-ref="scroller" class="no-scrollbar flex gap-3 overflow-x-auto scroll-smooth px-4 pb-2 sm:px-6 lg:px-8">
            <template x-for="t in titles" :key="t.id">
                <div class="w-32 shrink-0 sm:w-36 md:w-40 lg:w-44">
                    <x-ui.title-card :item="'t'" :showProgress="$showProgress" />
                </div>
            </template>
        </div>

        <button type="button" @click="$refs.scroller.scrollBy({ left: $refs.scroller.clientWidth * 0.8, behavior: 'smooth' })"
            class="absolute right-0 top-0 z-10 hidden h-full w-12 items-center justify-center bg-gradient-to-l from-gray-950 to-transparent text-white opacity-0 transition-opacity hover:opacity-100 group-hover/row:opacity-100 lg:flex"
            aria-label="Scroll right">
            <x-icon name="chevron-right" :size="28" />
        </button>
    </div>
</section>
