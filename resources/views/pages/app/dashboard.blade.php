<x-layout.app :pageTitle="$pageTitle ?? null">
    @php($series = \App\Support\NgData::periodSeries())
    @php($causeMeta = \App\Support\NgData::causeMeta())

    @push('head')
        <script src="https://cdn.jsdelivr.net/npm/apexcharts@3.49.1/dist/apexcharts.min.js"></script>
    @endpush

    <div x-data="{
        get m() { return window.ngHelpers.computeMetrics($store.ngo.campaigns, $store.ngo.donations, $store.ngo.donors); },
        get active() { return window.ngHelpers.activeCampaigns($store.ngo.campaigns).slice(0, 4); },
        get recent() { return window.ngHelpers.recentDonations($store.ngo.donations, 6); },
    }">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-heading" x-text="$t('dashboard.title')"></h1>
            <p class="mt-1 text-sm text-muted" x-text="$t('dashboard.welcome', { name: $store.auth.user?.name || '' })"></p>
        </div>

        {{-- KPIs --}}
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">
            <x-ui.stats-card titleKey="dashboard.kpis.monthRaised" value="$currency(m.monthRaised)" icon="hand-heart" accent="brand" trend="up" trendValue="9%" />
            <x-ui.stats-card titleKey="dashboard.kpis.activeDonors" value="m.activeDonors" icon="users" accent="info" trend="up" trendValue="4%" />
            <x-ui.stats-card titleKey="dashboard.kpis.recurring" value="m.recurringDonations" icon="repeat" accent="success" trend="up" trendValue="6%" />
            <x-ui.stats-card titleKey="dashboard.kpis.goal" value="m.goalProgress + '%'" icon="target" accent="warning" />
        </div>

        {{-- Charts --}}
        <div class="mt-5 grid grid-cols-1 gap-5 xl:grid-cols-3">
            <div class="surface-card rounded-2xl border p-5 xl:col-span-2">
                <h3 class="text-base font-semibold text-heading" x-text="$t('dashboard.raisedTitle')"></h3>
                <div class="mt-4" x-data="raisedChart()" x-init="render()" x-ref="el"></div>
            </div>
            <div class="surface-card rounded-2xl border p-5">
                <h3 class="text-base font-semibold text-heading" x-text="$t('dashboard.byCauseTitle')"></h3>
                <div class="mt-4" x-data="byCauseChart()" x-init="render()" x-ref="el"></div>
            </div>
        </div>

        {{-- Active campaigns + recent donations --}}
        <div class="mt-5 grid grid-cols-1 gap-5 xl:grid-cols-3">
            <div class="surface-card rounded-2xl border p-5 xl:col-span-2">
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-semibold text-heading" x-text="$t('dashboard.activeCampaigns')"></h3>
                    <a href="{{ route('app.campaigns') }}" class="text-sm font-medium text-brand-600 hover:text-brand-700" x-text="$t('common.viewAll')"></a>
                </div>
                <div class="mt-4 space-y-5">
                    <template x-for="c in active" :key="c.id">
                        <div>
                            <div class="mb-1.5 flex items-center justify-between gap-3">
                                <span class="truncate text-sm font-medium text-heading" x-text="c.title"></span>
                                <span class="shrink-0 text-xs text-muted" x-text="$t('causes.' + c.cause)"></span>
                            </div>
                            <div class="h-1.5 w-full overflow-hidden rounded-full bg-gray-100 dark:bg-gray-800">
                                <div class="h-full rounded-full bg-brand-500 transition-all" :style="`width: ${window.ngHelpers.goalProgress(c)}%`"></div>
                            </div>
                            <div class="mt-1 flex items-center justify-between text-xs text-muted">
                                <span x-text="$currency(c.raised) + ' / ' + $currency(c.goal)"></span>
                                <span x-text="$t('campaign.donorsCount', { count: c.donors })"></span>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <div class="surface-card rounded-2xl border p-5">
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-semibold text-heading" x-text="$t('dashboard.recentDonations')"></h3>
                    <a href="{{ route('app.donations') }}" class="text-sm font-medium text-brand-600 hover:text-brand-700" x-text="$t('common.viewAll')"></a>
                </div>
                <div class="mt-2 divide-y divide-themed">
                    <template x-for="d in recent" :key="d.id">
                        <div class="flex items-center gap-3 py-3">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-brand-500 text-xs font-bold text-white" x-text="d.donorName.split(' ').slice(0,2).map(w => w[0]).join('')"></span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-medium text-heading" x-text="d.donorName"></p>
                                <p class="truncate text-xs text-muted" x-text="d.campaignTitle"></p>
                            </div>
                            <div class="flex flex-col items-end">
                                <span class="text-sm font-semibold text-heading" x-text="$currency(d.amount)"></span>
                                <span class="text-[11px] text-muted" x-text="$date(d.date)"></span>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            const NG_SERIES = @json($series);
            const NG_CAUSEMETA = @json($causeMeta);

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
            function raisedChart() {
                return { chart: null, render() {
                    const base = chartBase();
                    this.chart = new ApexCharts(this.$refs.el, {
                        ...base, chart: { ...base.chart, type: 'area', height: 300 },
                        colors: ['#465fff'],
                        fill: { type: 'gradient', gradient: { opacityFrom: 0.4, opacityTo: 0.05 } },
                        xaxis: { categories: NG_SERIES.categories },
                        yaxis: { labels: { formatter: (v) => window.ngHelpers.formatCompact(v) } },
                        series: [{ name: $t('dashboard.raised'), data: NG_SERIES.raised }],
                    });
                    this.chart.render();
                } };
            }
            function byCauseChart() {
                return { chart: null, render() {
                    const base = chartBase();
                    const data = window.ngHelpers.byCause(Alpine.store('ngo').campaigns);
                    this.chart = new ApexCharts(this.$refs.el, {
                        ...base, chart: { ...base.chart, type: 'donut', height: 300 },
                        labels: data.map(c => $t('causes.' + c.cause)),
                        colors: data.map(c => NG_CAUSEMETA[c.cause].color),
                        series: data.map(c => c.amount),
                        legend: { ...base.legend, position: 'bottom' },
                        plotOptions: { pie: { donut: { size: '68%' } } },
                        tooltip: { ...base.tooltip, y: { formatter: (v) => window.ngHelpers.formatCurrency(v) } },
                    });
                    this.chart.render();
                } };
            }
        </script>
    @endpush
</x-layout.app>
