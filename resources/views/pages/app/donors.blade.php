<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="donorsPage()">
        <x-app.page-header title="donorsAdmin.title" subtitle="donorsAdmin.subtitle" />

        <div class="surface-card mb-5 rounded-2xl border p-4">
            <div class="relative max-w-md">
                <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-muted"><x-icon name="search" :size="16" /></span>
                <input x-model="query" @input="page = 1" :placeholder="$t('donorsAdmin.searchPlaceholder')"
                    class="focus-ring h-10 w-full rounded-lg border border-themed bg-transparent pl-10 pr-3 text-sm text-body" />
            </div>
        </div>

        <div class="surface-card overflow-hidden rounded-2xl border">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-themed text-muted">
                            <th class="px-5 py-3 font-medium" x-text="$t('donorsAdmin.columns.name')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('donorsAdmin.columns.total')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('donorsAdmin.columns.donations')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('donorsAdmin.columns.recurring')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('donorsAdmin.columns.since')"></th>
                            <th class="px-5 py-3"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="d in paged" :key="d.id">
                            <tr class="border-b border-themed last:border-0">
                                <td class="px-5 py-3">
                                    <div class="flex items-center gap-3">
                                        <img :src="d.avatar" alt="" class="h-9 w-9 rounded-full object-cover" />
                                        <div>
                                            <p class="font-medium text-heading" x-text="d.name"></p>
                                            <p class="text-xs text-muted" x-text="d.email"></p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-3 font-semibold text-heading" x-text="$currency(d.totalDonated)"></td>
                                <td class="px-5 py-3 text-body" x-text="d.donationCount"></td>
                                <td class="px-5 py-3">
                                    <template x-if="d.recurring"><span class="inline-flex items-center gap-1.5 rounded-full bg-brand-50 px-2.5 py-1 text-xs font-medium text-brand-600 dark:bg-brand-500/15 dark:text-brand-400"><x-icon name="repeat" :size="12" /><span x-text="$t('donors.recurring')"></span></span></template>
                                    <template x-if="!d.recurring"><span class="inline-flex rounded-full bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-700 dark:bg-gray-800 dark:text-gray-300" x-text="$t('donorsAdmin.oneTime')"></span></template>
                                </td>
                                <td class="px-5 py-3 text-muted" x-text="$date(d.since)"></td>
                                <td class="px-5 py-3 text-right">
                                    <button type="button" @click="selected = d" :aria-label="$t('common.view')" class="flex h-8 w-8 items-center justify-center rounded-lg border border-themed text-muted hover:text-brand-500"><x-icon name="eye" :size="15" /></button>
                                </td>
                            </tr>
                        </template>
                        <template x-if="paged.length === 0">
                            <tr><td colspan="6" class="px-5 py-10 text-center text-sm text-muted" x-text="$t('common.noResults')"></td></tr>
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

        {{-- Drawer --}}
        <div x-show="selected" x-cloak class="fixed inset-0 z-[80]" @keydown.escape.window="selected = null">
            <div class="absolute inset-0 bg-gray-900/50" @click="selected = null"></div>
            <div class="surface-card absolute right-0 top-0 h-full w-full max-w-md overflow-y-auto border-l p-6 shadow-theme-xl" x-transition>
                <div class="mb-5 flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-heading" x-text="$t('donorsAdmin.detailTitle')"></h3>
                    <button type="button" @click="selected = null" class="text-muted hover:text-heading"><x-icon name="x" :size="20" /></button>
                </div>
                <template x-if="selected">
                    <div class="space-y-6">
                        <div class="flex items-center gap-4">
                            <img :src="selected.avatar" alt="" class="h-16 w-16 rounded-full object-cover" />
                            <div class="min-w-0">
                                <p class="truncate font-semibold text-heading" x-text="selected.name"></p>
                                <p class="truncate text-sm text-muted" x-text="selected.email"></p>
                                <p class="text-sm text-muted" x-text="selected.phone"></p>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div class="rounded-xl border border-themed p-4">
                                <p class="text-xs text-muted" x-text="$t('donorsAdmin.columns.total')"></p>
                                <p class="mt-1 text-lg font-bold text-brand-600 dark:text-brand-400" x-text="$currency(selected.totalDonated)"></p>
                            </div>
                            <div class="rounded-xl border border-themed p-4">
                                <p class="text-xs text-muted" x-text="$t('donorsAdmin.columns.donations')"></p>
                                <p class="mt-1 text-lg font-bold text-heading" x-text="selected.donationCount"></p>
                            </div>
                        </div>
                        <template x-if="selected.recurring">
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-brand-50 px-2.5 py-1 text-xs font-medium text-brand-600 dark:bg-brand-500/15 dark:text-brand-400"><x-icon name="repeat" :size="12" /><span x-text="$t('donors.recurringDonor')"></span></span>
                        </template>
                        <div>
                            <h4 class="text-sm font-semibold text-heading" x-text="$t('donorsAdmin.history')"></h4>
                            <div class="mt-2 divide-y divide-themed">
                                <template x-if="history.length === 0"><p class="py-4 text-sm text-muted" x-text="$t('donorsAdmin.noHistory')"></p></template>
                                <template x-for="d in history" :key="d.id">
                                    <div class="flex items-center gap-3 py-3">
                                        <span class="flex h-9 w-9 items-center justify-center rounded-full bg-brand-500 text-xs font-bold text-white" x-text="initials(d.donorName)"></span>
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
                </template>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function donorsPage() {
                return {
                    query: '', page: 1, perPage: 10, selected: null,
                    get filtered() { return window.ngHelpers.searchDonors(Alpine.store('ngo').donors, this.query); },
                    get totalPages() { return window.ngHelpers.totalPages(this.filtered.length, this.perPage); },
                    get paged() { return window.ngHelpers.paginate(this.filtered, this.page, this.perPage); },
                    get history() { return this.selected ? window.ngHelpers.donationsByDonor(Alpine.store('ngo').donations, this.selected.id) : []; },
                    initials(name) { return name.split(' ').slice(0, 2).map(w => (w[0] || '').toUpperCase()).join(''); },
                };
            }
        </script>
    @endpush
</x-layout.app>
