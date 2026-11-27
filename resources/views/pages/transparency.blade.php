<x-layout.public :pageTitle="$pageTitle ?? null">
    @php($byCause = \App\Support\NgData::byCause())
    @php($causeMeta = \App\Support\NgData::causeMeta())
    @php($totalRaised = array_sum(array_map(fn ($c) => $c['amount'], $byCause)))
    @php($series = \App\Support\NgData::periodSeries())
    @php($useOfFunds = [['key' => 'programs', 'value' => 78, 'color' => '#465fff'], ['key' => 'operations', 'value' => 14, 'color' => '#0ba5ec'], ['key' => 'fundraising', 'value' => 8, 'color' => '#f79009']])
    @php($reports = [['key' => 'annual2025', 'size' => '2.4 MB'], ['key' => 'financial2025', 'size' => '1.1 MB'], ['key' => 'impact2025', 'size' => '3.8 MB'], ['key' => 'bylaws', 'size' => '320 KB']])

    @push('head')
        <script src="https://cdn.jsdelivr.net/npm/apexcharts@3.49.1/dist/apexcharts.min.js"></script>
    @endpush

    <div class="mx-auto max-w-6xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-2xl text-center">
            <span class="inline-flex items-center gap-2 rounded-full bg-success-50 px-3 py-1 text-xs font-medium text-success-700 dark:bg-success-500/15">
                <x-icon name="shield-check" :size="14" /><span x-text="$t('transparency.badge')"></span>
            </span>
            <h1 class="mt-4 text-3xl font-bold text-heading sm:text-4xl" x-text="$t('transparency.title')"></h1>
            <p class="mt-3 text-muted" x-text="$t('transparency.subtitle')"></p>
        </div>

        <div class="mt-12 grid gap-6 lg:grid-cols-2">
            <div class="surface-card rounded-2xl border p-6">
                <h2 class="text-base font-semibold text-heading" x-text="$t('transparency.useTitle')"></h2>
                <p class="mt-1 text-sm text-muted" x-text="$t('transparency.useSubtitle')"></p>
                <div class="mt-4" x-data="useChart()" x-init="render()" x-ref="el"></div>
            </div>
            <div class="surface-card rounded-2xl border p-6">
                <h2 class="text-base font-semibold text-heading" x-text="$t('transparency.byCauseTitle')"></h2>
                <p class="mt-1 text-sm text-muted" x-text="$t('transparency.byCauseSubtitle', { total: $currency({{ $totalRaised }}) })"></p>
                <div class="mt-4" x-data="byCauseChart()" x-init="render()" x-ref="el"></div>
            </div>
        </div>

        <div class="surface-card mt-6 rounded-2xl border p-6">
            <h2 class="text-base font-semibold text-heading" x-text="$t('transparency.evolutionTitle')"></h2>
            <div class="mt-4" x-data="evolutionChart()" x-init="render()" x-ref="el"></div>
        </div>

        {{-- Reports --}}
        <div class="mt-12">
            <h2 class="text-xl font-bold text-heading" x-text="$t('transparency.reportsTitle')"></h2>
            <div class="mt-5 grid gap-4 sm:grid-cols-2">
                @foreach ($reports as $r)
                    <a href="#" class="surface-card flex items-center gap-4 rounded-2xl border p-4 transition hover:shadow-theme-md">
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-error-50 text-error-500 dark:bg-error-500/15">
                            <x-icon name="file-text" :size="20" />
                        </span>
                        <div class="flex-1">
                            <p class="text-sm font-medium text-heading" x-text="$t('transparency.reports.{{ $r['key'] }}')"></p>
                            <p class="text-xs text-muted">PDF · {{ $r['size'] }}</p>
                        </div>
                        <x-icon name="download" :size="18" class="text-muted" />
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            const NG_SERIES = @json($series);
            const NG_BYCAUSE = @json($byCause);
            const NG_CAUSEMETA = @json($causeMeta);
            const NG_USE = @json($useOfFunds);

            function chartBase() {
                const dark = Alpine.store('ui').darkMode;
                const fg = dark ? '#98a2b3' : '#667085';
                const grid = dark ? '#1f2937' : '#e4e7ec';
                return {
                    chart: { fontFamily: 'Outfit, sans-serif', foreColor: fg, toolbar: { show: false }, zoom: { enabled: false } },
                    grid: { borderColor: grid, strokeDashArray: 4 },
                    tooltip: { theme: dark ? 'dark' : 'light' },
                    legend: { labels: { colors: fg } },
                    dataLabels: { enabled: false },
                    stroke: { curve: 'smooth', width: 2 },
                };
            }
            function useChart() {
                return { chart: null, render() {
                    const base = chartBase();
                    this.chart = new ApexCharts(this.$refs.el, {
                        ...base, chart: { ...base.chart, type: 'donut', height: 300 },
                        labels: NG_USE.map(u => $t('transparency.use.' + u.key)),
                        colors: NG_USE.map(u => u.color),
                        series: NG_USE.map(u => u.value),
                        legend: { ...base.legend, position: 'bottom' },
                        dataLabels: { enabled: true, formatter: (v) => Math.round(Number(v)) + '%' },
                        plotOptions: { pie: { donut: { size: '68%' } } },
                    });
                    this.chart.render();
                } };
            }
            function byCauseChart() {
                return { chart: null, render() {
                    const base = chartBase();
                    this.chart = new ApexCharts(this.$refs.el, {
                        ...base, chart: { ...base.chart, type: 'donut', height: 300 },
                        labels: NG_BYCAUSE.map(c => $t('causes.' + c.cause)),
                        colors: NG_BYCAUSE.map(c => NG_CAUSEMETA[c.cause].color),
                        series: NG_BYCAUSE.map(c => c.amount),
                        legend: { ...base.legend, position: 'bottom' },
                        plotOptions: { pie: { donut: { size: '68%' } } },
                        tooltip: { ...base.tooltip, y: { formatter: (v) => window.ngHelpers.formatCurrency(v) } },
                    });
                    this.chart.render();
                } };
            }
            function evolutionChart() {
                return { chart: null, render() {
                    const base = chartBase();
                    this.chart = new ApexCharts(this.$refs.el, {
                        ...base, chart: { ...base.chart, type: 'area', height: 300 },
                        colors: ['#465fff'],
                        fill: { type: 'gradient', gradient: { opacityFrom: 0.4, opacityTo: 0.05 } },
                        xaxis: { categories: NG_SERIES.categories },
                        yaxis: { labels: { formatter: (v) => window.ngHelpers.formatCompact(v) } },
                        series: [{ name: $t('transparency.raised'), data: NG_SERIES.raised }],
                    });
                    this.chart.render();
                } };
            }
        </script>
    @endpush
</x-layout.public>
