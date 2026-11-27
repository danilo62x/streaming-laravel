@props([
    'poster' => '',          // JS expression for the poster src
    'title' => '',           // JS expression for the title
    'subtitle' => 'null',    // JS expression for the subtitle
    'durationExpr' => '5400', // JS expression: total runtime in seconds
    'initialProgress' => '0', // JS expression: initial progress 0..100
])
{{--
  Fully styled but intentionally non-functional player. The controls are
  interactive enough to feel real (play/pause, seek, mute, volume) without
  actually streaming anything.
--}}
<div class="group relative aspect-video w-full overflow-hidden rounded-xl bg-black ring-1 ring-white/10"
    x-data="{
        playing: false,
        progress: {{ $initialProgress }},
        muted: false,
        volume: 80,
        duration: {{ $durationExpr }},
        get current() { return Math.round((this.progress / 100) * this.duration); },
    }">
    <img :src="{{ $poster }}" :alt="{{ $title }}" class="absolute inset-0 h-full w-full object-cover opacity-60" />
    <div class="absolute inset-0 bg-gradient-to-t from-black via-black/20 to-black/40"></div>

    {{-- top overlay --}}
    <div class="absolute left-0 right-0 top-0 flex items-start justify-between p-4 sm:p-6">
        <div>
            <p class="text-xs uppercase tracking-wider text-white/60" x-text="$t('player.playing')"></p>
            <h2 class="mt-1 text-lg font-bold text-white sm:text-2xl" x-text="{{ $title }}"></h2>
            <p class="text-sm text-white/70" x-show="{{ $subtitle }}" x-text="{{ $subtitle }}"></p>
        </div>
    </div>

    {{-- center play / pause --}}
    <button type="button" @click="playing = !playing" class="absolute inset-0 flex items-center justify-center" :aria-label="playing ? 'Pause' : 'Play'">
        <span class="flex h-16 w-16 items-center justify-center rounded-full bg-white/15 text-white backdrop-blur transition group-hover:bg-white/25 sm:h-20 sm:w-20">
            <template x-if="playing"><x-icon name="pause" :size="32" /></template>
            <template x-if="!playing"><x-icon name="play" :size="32" /></template>
        </span>
    </button>

    {{-- controls bar --}}
    <div class="absolute inset-x-0 bottom-0 space-y-2 bg-gradient-to-t from-black/90 to-transparent p-4 sm:p-5">
        <input type="range" min="0" max="100" x-model.number="progress"
            class="h-1.5 w-full cursor-pointer appearance-none rounded-full bg-white/25"
            :style="`background: linear-gradient(to right, #465fff ${progress}%, rgba(255,255,255,0.25) ${progress}%)`"
            aria-label="Seek" />

        <div class="flex items-center gap-3 text-white">
            <button type="button" @click="playing = !playing" aria-label="Play/Pause">
                <template x-if="playing"><x-icon name="pause" :size="22" /></template>
                <template x-if="!playing"><x-icon name="play" :size="22" /></template>
            </button>
            <button type="button" @click="progress = Math.max(0, progress - 5)" aria-label="Rewind"><x-icon name="skip-back" :size="20" /></button>
            <button type="button" @click="progress = Math.min(100, progress + 5)" aria-label="Forward"><x-icon name="skip-forward" :size="20" /></button>

            <div class="flex items-center gap-2">
                <button type="button" @click="muted = !muted" aria-label="Mute">
                    <template x-if="muted || volume === 0"><x-icon name="volume-x" :size="20" /></template>
                    <template x-if="!muted && volume > 0"><x-icon name="volume" :size="20" /></template>
                </button>
                <input type="range" min="0" max="100" :value="muted ? 0 : volume" @input="volume = Number($event.target.value); muted = false"
                    class="hidden h-1 w-20 cursor-pointer appearance-none rounded-full bg-white/25 sm:block" aria-label="Volume" />
            </div>

            <span class="ml-1 text-xs tabular-nums text-white/80" x-text="$timecode(current) + ' / ' + $timecode(duration)"></span>

            <div class="ml-auto flex items-center gap-3">
                <span class="hidden rounded border border-white/30 px-1.5 text-[10px] font-semibold sm:inline" x-text="$t('player.subtitles')"></span>
                <button type="button" :aria-label="$t('player.quality')"><x-icon name="settings2" :size="20" /></button>
                <button type="button" aria-label="Fullscreen"><x-icon name="fullscreen" :size="20" /></button>
            </div>
        </div>
    </div>
</div>
