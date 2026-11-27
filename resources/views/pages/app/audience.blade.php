<x-layout.app :pageTitle="$pageTitle">
    @push('head')
        <script src="https://cdn.jsdelivr.net/npm/apexcharts@4.5.0/dist/apexcharts.min.js"></script>
    @endpush

    <div class="space-y-6" x-data="audiencePage()">
        <header>
            <h1 class="text-2xl font-bold text-heading" x-text="$t('audience.title')"></h1>
            <p class="mt-1 text-sm text-muted" x-text="$t('audience.subtitle')"></p>
        </header>

        <div class="surface-card rounded-2xl border p-5">
            <h3 class="text-base font-semibold text-heading" x-text="$t('audience.retentionTitle')"></h3>
            <p class="mb-2 text-sm text-muted" x-text="$t('audience.retentionSubtitle')"></p>
            <div x-ref="retentionChart"></div>
        </div>

        <div class="grid gap-4 lg:grid-cols-3">
            <div class="surface-card rounded-2xl border p-5 lg:col-span-2">
                <h3 class="text-base font-semibold text-heading" x-text="$t('audience.hoursTitle')"></h3>
                <p class="mb-2 text-sm text-muted" x-text="$t('audience.hoursSubtitle')"></p>
                <div x-ref="hoursChart"></div>
            </div>
            <div class="surface-card rounded-2xl border p-5">
                <h3 class="text-base font-semibold text-heading" x-text="$t('audience.devicesTitle')"></h3>
                <p class="mb-2 text-sm text-muted" x-text="$t('audience.devicesSubtitle')"></p>
                <div x-ref="devicesChart"></div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function audiencePage() {
            return {
                _charts: [],
                init() {
                    if (typeof ApexCharts === 'undefined') return;
                    const dark = () => $store.ui.darkMode;
                    const fg = () => (dark() ? '#98a2b3' : '#667085');
                    const grid = () => (dark() ? '#1f2937' : '#e4e7ec');
                    const retention = window.stHelpers.retentionSeries();
                    const views = window.stHelpers.viewsSeries();
                    const devices = window.stHelpers.deviceShare();

                    const retentionChart = new ApexCharts(this.$refs.retentionChart, {
                        chart: { type: 'line', height: 320, fontFamily: 'Outfit, sans-serif', foreColor: fg(), toolbar: { show: false } },
                        series: [{ name: $t('audience.retentionTitle'), data: retention }],
                        xaxis: { categories: retention.map((_, i) => $t('audience.minute', { n: i * 10 })) },
                        yaxis: { max: 100, labels: { formatter: (v) => Math.round(v) + '%' } },
                        colors: ['#465fff'],
                        grid: { borderColor: grid(), strokeDashArray: 4 },
                        stroke: { curve: 'smooth', width: 3 },
                        markers: { size: 4 },
                        dataLabels: { enabled: false },
                        tooltip: { theme: dark() ? 'dark' : 'light' },
                    });
                    retentionChart.render();

                    const hoursChart = new ApexCharts(this.$refs.hoursChart, {
                        chart: { type: 'bar', height: 320, fontFamily: 'Outfit, sans-serif', foreColor: fg(), toolbar: { show: false } },
                        series: [{ name: $t('dashboard.hours'), data: views.map((v) => v.hours) }],
                        xaxis: { categories: views.map((v) => v.label) },
                        colors: ['#465fff'],
                        grid: { borderColor: grid(), strokeDashArray: 4 },
                        plotOptions: { bar: { borderRadius: 4, columnWidth: '55%' } },
                        dataLabels: { enabled: false },
                        tooltip: { theme: dark() ? 'dark' : 'light' },
                    });
                    hoursChart.render();

                    const devicesChart = new ApexCharts(this.$refs.devicesChart, {
                        chart: { type: 'donut', height: 320, fontFamily: 'Outfit, sans-serif', foreColor: fg() },
                        series: devices.map((d) => d.value),
                        labels: devices.map((d) => $t('audience.devices.' + d.device)),
                        colors: ['#465fff', '#7592ff', '#12b76a', '#f79009'],
                        legend: { position: 'bottom' },
                        plotOptions: { pie: { donut: { size: '62%' } } },
                        dataLabels: { enabled: true, formatter: (val) => Math.round(Number(val)) + '%' },
                        tooltip: { theme: dark() ? 'dark' : 'light' },
                    });
                    devicesChart.render();
                    this._charts = [retentionChart, hoursChart, devicesChart];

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
