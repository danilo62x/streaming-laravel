<x-layout.consumer :pageTitle="$pageTitle">
    @php($plans = \App\Support\StData::plans())
    <div class="min-h-screen pb-20 pt-28" style="background-color: var(--tx-body-bg)" x-data>
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
            <header class="text-center">
                <h1 class="text-3xl font-extrabold text-heading sm:text-4xl" x-text="$t('plans.title')"></h1>
                <p class="mt-2 text-base text-muted" x-text="$t('plans.subtitle')"></p>
            </header>

            <div class="mt-10 grid gap-6 md:grid-cols-3">
                @foreach ($plans as $plan)
                    <div class="surface-card relative flex flex-col rounded-2xl border p-6 {{ ($plan['highlight'] ?? false) ? 'border-brand-500 shadow-theme-lg ring-1 ring-brand-500' : '' }}">
                        @if ($plan['highlight'] ?? false)
                            <span class="absolute -top-3 left-1/2 -translate-x-1/2 rounded-full bg-brand-500 px-3 py-1 text-xs font-semibold text-white" x-text="$t('plans.popular')"></span>
                        @endif

                        <h3 class="text-lg font-bold text-heading" x-text="$t('plans.names.{{ $plan['key'] }}')"></h3>
                        <p class="mt-1 text-sm text-muted" x-text="$t('plans.descriptions.{{ $plan['key'] }}')"></p>

                        <div class="mt-5 flex items-end gap-1">
                            <span class="text-3xl font-extrabold text-heading" x-text="$currency({{ $plan['price'] }})"></span>
                            <span class="mb-1 text-sm text-muted" x-text="$t('plans.perMonth')"></span>
                        </div>

                        <ul class="mt-6 flex-1 space-y-3">
                            <li class="flex items-center gap-2.5 text-sm text-body">
                                <span class="flex h-5 w-5 items-center justify-center rounded-full bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400"><x-icon name="monitor" :size="12" :strokeWidth="2.4" /></span>
                                <span x-text="$t('plans.screens', { count: {{ $plan['screens'] }} })"></span>
                            </li>
                            <li class="flex items-center gap-2.5 text-sm text-body">
                                <span class="flex h-5 w-5 items-center justify-center rounded-full bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400"><x-icon name="tv" :size="12" :strokeWidth="2.4" /></span>
                                <span x-text="$t('plans.quality', { quality: @js($plan['quality']) })"></span>
                            </li>
                            <li class="flex items-center gap-2.5 text-sm {{ $plan['downloads'] ? 'text-body' : 'text-muted' }}">
                                <span class="flex h-5 w-5 items-center justify-center rounded-full {{ $plan['downloads'] ? 'bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400' : 'bg-gray-100 text-gray-400 dark:bg-gray-800' }}">
                                    <x-icon name="{{ $plan['downloads'] ? 'download' : 'x' }}" :size="12" :strokeWidth="2.4" />
                                </span>
                                <span x-text="$t('{{ $plan['downloads'] ? 'plans.downloads' : 'plans.noDownloads' }}')"></span>
                            </li>
                            <li class="flex items-center gap-2.5 text-sm text-body">
                                <span class="flex h-5 w-5 items-center justify-center rounded-full bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400"><x-icon name="film" :size="12" :strokeWidth="2.4" /></span>
                                <span x-text="$t('plans.featureCatalog')"></span>
                            </li>
                        </ul>

                        <button type="button"
                            @click="$store.ui.notifySuccess($t('plans.choose') + ': ' + $t('plans.names.{{ $plan['key'] }}') + ' · ' + $currency({{ $plan['price'] }}) + $t('plans.perMonth'))"
                            class="mt-7 h-11 rounded-lg text-sm font-semibold transition {{ ($plan['highlight'] ?? false) ? 'bg-brand-500 text-white hover:bg-brand-600' : 'border border-themed text-body hover:bg-gray-50 dark:hover:bg-gray-800' }}"
                            x-text="$t('plans.choose')"></button>
                    </div>
                @endforeach
            </div>

            {{-- comparison table --}}
            <section class="mt-14">
                <h2 class="mb-4 text-center text-xl font-bold text-heading" x-text="$t('plans.compareTitle')"></h2>
                <div class="surface-card overflow-hidden rounded-2xl border">
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="border-b border-themed">
                                    <th class="px-5 py-4 text-left font-medium text-muted" x-text="$t('plans.feature')"></th>
                                    @foreach ($plans as $p)
                                        <th class="px-5 py-4 text-center font-semibold text-heading" x-text="$t('plans.names.{{ $p['key'] }}')"></th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="border-b border-themed">
                                    <td class="px-5 py-3.5 text-body" x-text="$t('plans.featureScreens')"></td>
                                    @foreach ($plans as $p)
                                        <td class="px-5 py-3.5 text-center font-medium text-heading">{{ $p['screens'] }}</td>
                                    @endforeach
                                </tr>
                                <tr class="border-b border-themed">
                                    <td class="px-5 py-3.5 text-body" x-text="$t('plans.featureQuality')"></td>
                                    @foreach ($plans as $p)
                                        <td class="px-5 py-3.5 text-center font-medium text-heading">{{ $p['quality'] }}</td>
                                    @endforeach
                                </tr>
                                <tr class="border-b border-themed">
                                    <td class="px-5 py-3.5 text-body" x-text="$t('plans.featureDownloads')"></td>
                                    @foreach ($plans as $p)
                                        <td class="px-5 py-3.5 text-center font-medium text-heading">
                                            @if ($p['downloads'])
                                                <x-icon name="check" :size="16" class="mx-auto text-success-500" />
                                            @else
                                                <span class="text-muted">—</span>
                                            @endif
                                        </td>
                                    @endforeach
                                </tr>
                                <tr class="border-b border-themed">
                                    <td class="px-5 py-3.5 text-body" x-text="$t('plans.featureCatalog')"></td>
                                    @foreach ($plans as $p)
                                        <td class="px-5 py-3.5 text-center"><x-icon name="check" :size="16" class="mx-auto text-success-500" /></td>
                                    @endforeach
                                </tr>
                                <tr class="border-b border-themed">
                                    <td class="px-5 py-3.5 text-body" x-text="$t('plans.featureCancel')"></td>
                                    @foreach ($plans as $p)
                                        <td class="px-5 py-3.5 text-center"><x-icon name="check" :size="16" class="mx-auto text-success-500" /></td>
                                    @endforeach
                                </tr>
                                <tr>
                                    <td class="px-5 py-4 text-body" x-text="$t('plans.perMonth')"></td>
                                    @foreach ($plans as $p)
                                        <td class="px-5 py-4 text-center font-bold text-brand-600 dark:text-brand-400" x-text="$currency({{ $p['price'] }})"></td>
                                    @endforeach
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
        </div>
    </div>
</x-layout.consumer>
