<x-layout.app :pageTitle="$pageTitle">
    @push('head')
        <script src="https://cdn.jsdelivr.net/npm/apexcharts@4.5.0/dist/apexcharts.min.js"></script>
    @endpush

    <div class="space-y-6" x-data="dashboardPage()">
        <header>
            <h1 class="text-2xl font-bold text-heading" x-text="$t('dashboard.title')"></h1>
            <p class="mt-1 text-sm text-muted" x-text="$t('dashboard.subtitle')"></p>
        </header>

        {{-- KPIs --}}
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <template x-for="k in kpis" :key="k.title">
                <div class="surface-card rounded-2xl border p-5">
                    <div class="flex items-start justify-between">
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl"
                            :class="{
                                'bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400': k.accent === 'brand',
                                'bg-success-50 text-success-600 dark:bg-success-500/15 dark:text-success-500': k.accent === 'success',
                                'bg-warning-50 text-warning-600 dark:bg-warning-500/15 dark:text-warning-500': k.accent === 'warning',
                            }">
                            <template x-if="k.icon === 'users'"><x-icon name="users" :size="22" /></template>
                            <template x-if="k.icon === 'trending-down'"><x-icon name="trending-down" :size="22" /></template>
                            <template x-if="k.icon === 'clock'"><x-icon name="clock" :size="22" /></template>
                            <template x-if="k.icon === 'dollar'"><x-icon name="dollar" :size="22" /></template>
                        </span>
                        <span class="inline-flex items-center gap-0.5 text-xs font-semibold" :class="k.delta >= 0 ? 'text-success-600' : 'text-error-600'">
                            <template x-if="k.delta >= 0"><x-icon name="arrow-up" :size="12" /></template>
                            <template x-if="k.delta < 0"><x-icon name="arrow-down" :size="12" /></template>
                            <span x-text="Math.abs(k.delta) + '%'"></span>
                        </span>
                    </div>
                    <p class="mt-4 text-2xl font-bold text-heading" x-text="k.value"></p>
                    <p class="mt-1 text-sm text-muted" x-text="k.title"></p>
                </div>
            </template>
        </div>

        {{-- charts --}}
        <div class="grid gap-4 lg:grid-cols-3">
            <div class="surface-card rounded-2xl border p-5 lg:col-span-2">
                <h3 class="text-base font-semibold text-heading" x-text="$t('dashboard.viewsTitle')"></h3>
                <p class="mb-2 text-sm text-muted" x-text="$t('dashboard.viewsSubtitle')"></p>
                <div x-ref="viewsChart"></div>
            </div>
            <div class="surface-card rounded-2xl border p-5">
                <h3 class="text-base font-semibold text-heading" x-text="$t('dashboard.genreTitle')"></h3>
                <p class="mb-2 text-sm text-muted" x-text="$t('dashboard.genreSubtitle')"></p>
                <div x-ref="genreChart"></div>
            </div>
        </div>

        {{-- top titles + recent subscribers --}}
        <div class="grid gap-4 lg:grid-cols-2">
            <div class="surface-card rounded-2xl border p-5">
                <h3 class="mb-4 text-base font-semibold text-heading" x-text="$t('dashboard.topTitles')"></h3>
                <ul class="space-y-3">
                    <template x-for="(tt, i) in top" :key="tt.slug">
                        <li class="flex items-center gap-3" x-show="getTitle(tt.slug)">
                            <span class="w-5 text-sm font-bold text-muted" x-text="i + 1"></span>
                            <img :src="getTitle(tt.slug)?.poster" :alt="getTitle(tt.slug)?.name" class="h-12 w-9 rounded object-cover" />
                            <div class="min-w-0 flex-1">
                                <a :href="`/titulo/${tt.slug}`" class="truncate text-sm font-medium text-heading hover:text-brand-600" x-text="getTitle(tt.slug)?.name"></a>
                                <p class="text-xs text-muted" x-text="$t('dashboard.viewsLabel', { count: $number(tt.views) })"></p>
                            </div>
                            <span class="rounded-full bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-600 dark:bg-gray-800 dark:text-gray-300"
                                x-text="getTitle(tt.slug)?.type === 'series' ? $t('common.series') : $t('common.movie')"></span>
                        </li>
                    </template>
                </ul>
            </div>

            <div class="surface-card rounded-2xl border p-5">
                <h3 class="mb-4 text-base font-semibold text-heading" x-text="$t('dashboard.recentSubscribers')"></h3>
                <ul class="space-y-3">
                    <template x-for="s in recent" :key="s.id">
                        <li class="flex items-center gap-3">
                            <img :src="s.avatar" :alt="s.name" class="h-9 w-9 rounded-full object-cover" />
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-medium text-heading" x-text="s.name"></p>
                                <p class="truncate text-xs text-muted" x-text="s.email"></p>
                            </div>
                            <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium"
                                :class="{
                                    'bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-500': s.status === 'active',
                                    'bg-warning-50 text-warning-700 dark:bg-warning-500/15 dark:text-warning-500': s.status === 'paused',
                                    'bg-error-50 text-error-700 dark:bg-error-500/15 dark:text-error-500': s.status === 'cancelled',
                                }">
                                <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                                <span x-text="$t('plans.names.' + (window.stHelpers.getPlan(s.planSlug)?.key || 'basic'))"></span>
                            </span>
                        </li>
                    </template>
                </ul>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function dashboardPage() {
            return {
                _charts: [],
                getTitle: (slug) => $store.catalog.getTitle(slug),
                get metrics() { return window.stHelpers.metrics(); },
                get top() { return window.stHelpers.topTitles(); },
                get recent() {
                    return [...window.ST.subscribers].sort((a, b) => +new Date(b.since) - +new Date(a.since)).slice(0, 6);
                },
                get kpis() {
                    const m = this.metrics;
                    return [
                        { title: $t('dashboard.kpiSubscribers'), value: $compact(m.subscribers), icon: 'users', accent: 'brand', delta: m.subscribersDelta },
                        { title: $t('dashboard.kpiChurn'), value: m.churn + '%', icon: 'trending-down', accent: 'warning', delta: m.churnDelta },
                        { title: $t('dashboard.kpiHours'), value: $compact(m.hoursWatched), icon: 'clock', accent: 'success', delta: m.hoursWatchedDelta },
                        { title: $t('dashboard.kpiMrr'), value: $currency(m.mrr), icon: 'dollar', accent: 'brand', delta: m.mrrDelta },
                    ];
                },
                init() {
                    if (typeof ApexCharts === 'undefined') return;
                    const dark = () => $store.ui.darkMode;
                    const fg = () => (dark() ? '#98a2b3' : '#667085');
                    const grid = () => (dark() ? '#1f2937' : '#e4e7ec');
                    const views = window.stHelpers.viewsSeries();
                    const share = window.stHelpers.genreShare();

                    const viewsChart = new ApexCharts(this.$refs.viewsChart, {
                        chart: { type: 'area', height: 320, fontFamily: 'Outfit, sans-serif', foreColor: fg(), toolbar: { show: false }, stacked: false },
                        series: [
                            { name: $t('dashboard.views'), data: views.map((v) => v.views) },
                            { name: $t('dashboard.hours'), data: views.map((v) => v.hours) },
                        ],
                        xaxis: { categories: views.map((v) => v.label) },
                        colors: ['#465fff', '#12b76a'],
                        grid: { borderColor: grid(), strokeDashArray: 4 },
                        dataLabels: { enabled: false },
                        stroke: { curve: 'smooth', width: 2 },
                        fill: { type: 'gradient', gradient: { opacityFrom: 0.4, opacityTo: 0.05 } },
                        legend: { show: true, position: 'top', horizontalAlign: 'right' },
                        tooltip: { theme: dark() ? 'dark' : 'light' },
                    });
                    viewsChart.render();

                    const genreChart = new ApexCharts(this.$refs.genreChart, {
                        chart: { type: 'donut', height: 320, fontFamily: 'Outfit, sans-serif', foreColor: fg() },
                        series: share.map((s) => s.views),
                        labels: share.map((s) => $t('genres.' + window.stHelpers.genreKey(s.genre))),
                        colors: ['#465fff', '#7592ff', '#12b76a', '#f79009', '#f04438', '#0ba5ec', '#9cb9ff', '#667085'],
                        legend: { position: 'bottom' },
                        dataLabels: { enabled: false },
                        plotOptions: { pie: { donut: { size: '68%' } } },
                        tooltip: { theme: dark() ? 'dark' : 'light' },
                    });
                    genreChart.render();
                    this._charts = [viewsChart, genreChart];

                    this.$watch('$store.ui.darkMode', (d) => {
                        const opts = { chart: { foreColor: d ? '#98a2b3' : '#667085' }, grid: { borderColor: d ? '#1f2937' : '#e4e7ec' }, tooltip: { theme: d ? 'dark' : 'light' } };
                        this._charts.forEach((ch) => ch.updateOptions(opts));
                    });
                },
            };
        }
    </script>
    @endpush
</x-layout.app>
