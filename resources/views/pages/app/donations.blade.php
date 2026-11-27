<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="donationsPage()">
        <x-app.page-header title="donationsAdmin.title" subtitle="donationsAdmin.subtitle" />

        {{-- Filters --}}
        <div class="surface-card mb-5 flex flex-col gap-3 rounded-2xl border p-4 sm:flex-row sm:items-center">
            <div class="relative flex-1">
                <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-muted"><x-icon name="search" :size="16" /></span>
                <input :value="filters.query" @input="set({ query: $event.target.value })" :placeholder="$t('donationsAdmin.searchPlaceholder')"
                    class="focus-ring h-10 w-full rounded-lg border border-themed bg-transparent pl-10 pr-3 text-sm text-body" />
            </div>
            <select :value="filters.type" @change="set({ type: $event.target.value })" class="focus-ring h-10 rounded-lg border border-themed bg-transparent px-3 text-sm text-body">
                <option value="" x-text="$t('donationsAdmin.allTypes')"></option>
                <option value="unica" x-text="$t('donationType.unica')"></option>
                <option value="recorrente" x-text="$t('donationType.recorrente')"></option>
            </select>
            <select :value="filters.status" @change="set({ status: $event.target.value })" class="focus-ring h-10 rounded-lg border border-themed bg-transparent px-3 text-sm text-body">
                <option value="" x-text="$t('donationsAdmin.allStatuses')"></option>
                <option value="confirmada" x-text="$t('donationStatus.confirmada')"></option>
                <option value="pendente" x-text="$t('donationStatus.pendente')"></option>
                <option value="falha" x-text="$t('donationStatus.falha')"></option>
            </select>
            <select :value="filters.period" @change="set({ period: $event.target.value })" class="focus-ring h-10 rounded-lg border border-themed bg-transparent px-3 text-sm text-body">
                <option value="all" x-text="$t('donationsAdmin.allPeriods')"></option>
                <option value="30" x-text="$t('donationsAdmin.last30')"></option>
                <option value="90" x-text="$t('donationsAdmin.last90')"></option>
                <option value="365" x-text="$t('donationsAdmin.lastYear')"></option>
            </select>
            <button type="button" @click="$store.ngo.resetDonationFilters(); page = 1" class="h-10 rounded-lg border border-themed px-3 text-sm text-body hover:bg-gray-50 dark:hover:bg-gray-800" x-text="$t('common.clear')"></button>
        </div>

        <div class="surface-card overflow-hidden rounded-2xl border">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-themed text-muted">
                            <th class="px-5 py-3 font-medium" x-text="$t('donationsAdmin.columns.donor')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('donationsAdmin.columns.campaign')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('donationsAdmin.columns.type')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('donationsAdmin.columns.amount')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('donationsAdmin.columns.date')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('donationsAdmin.columns.status')"></th>
                            <th class="px-5 py-3"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="d in paged" :key="d.id">
                            <tr class="border-b border-themed last:border-0">
                                <td class="px-5 py-3">
                                    <div class="flex items-center gap-3">
                                        <span class="flex h-9 w-9 items-center justify-center rounded-full bg-brand-500 text-xs font-bold text-white" x-text="initials(d.donorName)"></span>
                                        <span class="font-medium text-heading" x-text="d.donorName"></span>
                                    </div>
                                </td>
                                <td class="px-5 py-3 text-muted" x-text="d.campaignTitle"></td>
                                <td class="px-5 py-3">
                                    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium" :class="d.type === 'recorrente' ? 'bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400' : 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300'" x-text="$t('donationType.' + d.type)"></span>
                                </td>
                                <td class="px-5 py-3 font-semibold text-heading" x-text="$currency(d.amount)"></td>
                                <td class="px-5 py-3 text-muted" x-text="$date(d.date)"></td>
                                <td class="px-5 py-3">
                                    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium" :class="statusClass(d.status)">
                                        <span class="h-1.5 w-1.5 rounded-full" :class="statusDot(d.status)"></span>
                                        <span x-text="$t('donationStatus.' + d.status)"></span>
                                    </span>
                                </td>
                                <td class="px-5 py-3 text-right">
                                    <button type="button" @click="selected = d" :aria-label="$t('common.view')" class="flex h-8 w-8 items-center justify-center rounded-lg border border-themed text-muted hover:text-brand-500"><x-icon name="eye" :size="15" /></button>
                                </td>
                            </tr>
                        </template>
                        <template x-if="paged.length === 0">
                            <tr><td colspan="7" class="px-5 py-10 text-center text-sm text-muted" x-text="$t('common.noResults')"></td></tr>
                        </template>
                    </tbody>
                </table>
            </div>
            <div class="flex items-center justify-between border-t border-themed px-5 py-3 text-sm" x-show="totalPages > 1">
                <button type="button" @click="page = Math.max(1, page - 1)" :disabled="page === 1" class="rounded-lg border border-themed px-3 py-1.5 text-body disabled:opacity-40" x-text="$t('common.previous')"></button>
                <span class="text-muted" x-text="page + ' / ' + totalPages"></span>
                <button type="button" @click="page = Math.min(totalPages, page + 1)" :disabled="page === totalPages" class="rounded-lg border border-themed px-3 py-1.5 text-body disabled:opacity-40" x-text="$t('common.next')"></button>
            </div>
        </div>

        {{-- Detail drawer --}}
        <div x-show="selected" x-cloak class="fixed inset-0 z-[80]" @keydown.escape.window="selected = null">
            <div class="absolute inset-0 bg-gray-900/50" @click="selected = null"></div>
            <div class="surface-card absolute right-0 top-0 h-full w-full max-w-md overflow-y-auto border-l p-6 shadow-theme-xl" x-transition>
                <div class="mb-5 flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-heading" x-text="$t('donationsAdmin.detailTitle')"></h3>
                    <button type="button" @click="selected = null" class="text-muted hover:text-heading"><x-icon name="x" :size="20" /></button>
                </div>
                <template x-if="selected">
                    <div class="space-y-5">
                        <div class="flex items-center gap-3">
                            <span class="flex h-14 w-14 items-center justify-center rounded-full bg-brand-500 text-base font-bold text-white" x-text="initials(selected.donorName)"></span>
                            <div>
                                <p class="font-semibold text-heading" x-text="selected.donorName"></p>
                                <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium" :class="statusClass(selected.status)">
                                    <span class="h-1.5 w-1.5 rounded-full" :class="statusDot(selected.status)"></span><span x-text="$t('donationStatus.' + selected.status)"></span>
                                </span>
                            </div>
                        </div>
                        <dl class="space-y-3 text-sm">
                            <div class="flex items-center justify-between border-b border-themed pb-3"><dt class="text-muted" x-text="$t('donationsAdmin.columns.amount')"></dt><dd class="font-medium text-heading" x-text="$currency(selected.amount)"></dd></div>
                            <div class="flex items-center justify-between border-b border-themed pb-3"><dt class="text-muted" x-text="$t('donationsAdmin.columns.campaign')"></dt><dd class="font-medium text-heading" x-text="selected.campaignTitle"></dd></div>
                            <div class="flex items-center justify-between border-b border-themed pb-3"><dt class="text-muted" x-text="$t('donationsAdmin.columns.type')"></dt><dd class="font-medium text-heading" x-text="$t('donationType.' + selected.type)"></dd></div>
                            <div class="flex items-center justify-between border-b border-themed pb-3"><dt class="text-muted" x-text="$t('donationsAdmin.method')"></dt><dd class="font-medium text-heading" x-text="$t('donate.methods.' + selected.method)"></dd></div>
                            <div class="flex items-center justify-between border-b border-themed pb-3"><dt class="text-muted" x-text="$t('donationsAdmin.columns.date')"></dt><dd class="font-medium text-heading" x-text="$date(selected.date)"></dd></div>
                        </dl>
                    </div>
                </template>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function donationsPage() {
                return {
                    page: 1, perPage: 10, selected: null,
                    get filters() { return Alpine.store('ngo').donationFilters; },
                    set(patch) { Alpine.store('ngo').setDonationFilters(patch); this.page = 1; },
                    get filtered() { return window.ngHelpers.filterDonations(Alpine.store('ngo').donations, this.filters); },
                    get totalPages() { return window.ngHelpers.totalPages(this.filtered.length, this.perPage); },
                    get paged() { return window.ngHelpers.paginate(this.filtered, this.page, this.perPage); },
                    initials(name) { return name.split(' ').slice(0, 2).map(w => (w[0] || '').toUpperCase()).join(''); },
                    statusClass(s) { return { confirmada: 'bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-500', pendente: 'bg-warning-50 text-warning-700 dark:bg-warning-500/15 dark:text-warning-500', falha: 'bg-error-50 text-error-600 dark:bg-error-500/15 dark:text-error-500' }[s]; },
                    statusDot(s) { return { confirmada: 'bg-success-500', pendente: 'bg-warning-500', falha: 'bg-error-500' }[s]; },
                };
            }
        </script>
    @endpush
</x-layout.app>
