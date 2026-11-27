@php($footerGenres = array_slice(\App\Support\StData::genres(), 0, 5))
@php($company = ['footer.about', 'footer.careers', 'footer.press', 'footer.blog'])
@php($support = ['footer.help', 'footer.faq', 'footer.terms', 'footer.privacy'])
@php($social = ['globe', 'mail', 'message-circle', 'star'])
@php($devices = ['tv', 'monitor', 'smartphone', 'cast'])
<footer class="border-t border-white/10 bg-gray-950 text-white/70" x-data>
    <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 gap-8 md:grid-cols-5">
            <div class="col-span-2">
                <div class="flex items-center gap-2.5">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-brand-500 text-white">
                        <x-icon name="play" :size="18" />
                    </span>
                    <span class="text-lg font-bold text-white" x-text="$t('brand')"></span>
                </div>
                <p class="mt-4 max-w-xs text-sm" x-text="$t('footer.tagline')"></p>
                <div class="mt-5 flex gap-2">
                    @foreach ($social as $icon)
                        <a href="#" aria-label="{{ $icon }}" class="flex h-10 w-10 items-center justify-center rounded-full border border-white/15 transition hover:border-white/40 hover:text-white">
                            <x-icon :name="$icon" :size="18" />
                        </a>
                    @endforeach
                </div>
            </div>

            <div>
                <h3 class="text-sm font-semibold text-white" x-text="$t('footer.explore')"></h3>
                <ul class="mt-4 space-y-3">
                    @foreach ($footerGenres as $g)
                        <li>
                            <a href="{{ route('browse', ['genre' => $g['slug']]) }}" class="text-sm transition hover:text-white" x-text="$t('genres.{{ $g['key'] }}')"></a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div>
                <h3 class="text-sm font-semibold text-white" x-text="$t('footer.company')"></h3>
                <ul class="mt-4 space-y-3">
                    @foreach ($company as $key)
                        <li><a href="#" class="text-sm transition hover:text-white" x-text="$t('{{ $key }}')"></a></li>
                    @endforeach
                </ul>
            </div>

            <div>
                <h3 class="text-sm font-semibold text-white" x-text="$t('footer.support')"></h3>
                <ul class="mt-4 space-y-3">
                    @foreach ($support as $key)
                        <li><a href="#" class="text-sm transition hover:text-white" x-text="$t('{{ $key }}')"></a></li>
                    @endforeach
                </ul>
            </div>
        </div>

        <div class="mt-12 flex flex-col items-start justify-between gap-4 border-t border-white/10 pt-6 sm:flex-row sm:items-center">
            <p class="text-sm">© {{ date('Y') }} <span x-text="$t('brand')"></span>. <span x-text="$t('footer.rights')"></span></p>
            <div class="flex items-center gap-3">
                <span class="text-xs uppercase tracking-wider text-white/40" x-text="$t('footer.devices')"></span>
                @foreach ($devices as $d)
                    <x-icon :name="$d" :size="18" class="text-white/50" />
                @endforeach
            </div>
        </div>
    </div>
</footer>
