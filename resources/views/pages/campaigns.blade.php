<x-layout.public :pageTitle="$pageTitle ?? null">
    @php($causeMeta = \App\Support\NgData::causeMeta())
    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8"
        x-data="{
            query: '',
            cause: '',
            get visible() {
                return window.ngHelpers
                    .filterCampaigns($store.ngo.campaigns, { query: this.query, cause: this.cause, status: '' })
                    .filter(c => c.status !== 'rascunho');
            },
            meta(cause) { return ($store.ngo && window.NG.causeMeta[cause]) || { icon: 'target', color: '#465fff' }; },
        }">
        <div class="mx-auto max-w-2xl text-center">
            <h1 class="text-3xl font-bold text-heading sm:text-4xl" x-text="$t('campaigns.title')"></h1>
            <p class="mt-3 text-muted" x-text="$t('campaigns.subtitle')"></p>
        </div>

        {{-- Search --}}
        <div class="mx-auto mt-8 max-w-md">
            <div class="relative">
                <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-muted">
                    <x-icon name="search" :size="18" />
                </span>
                <input x-model="query" :placeholder="$t('campaigns.searchPlaceholder')"
                    class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent pl-11 pr-3 text-sm text-body" />
            </div>
        </div>

        {{-- Cause filters --}}
        <div class="mt-6 flex flex-wrap items-center justify-center gap-2">
            <button type="button" @click="cause = ''"
                class="inline-flex items-center gap-1.5 rounded-full border px-4 py-2 text-sm font-medium transition"
                :class="cause === '' ? 'border-brand-500 bg-brand-500 text-white' : 'border-themed text-body hover:border-brand-300'">
                <span x-text="$t('campaigns.allCauses')"></span>
            </button>
            @foreach ($causeMeta as $cause => $meta)
                <button type="button" @click="cause = (cause === '{{ $cause }}' ? '' : '{{ $cause }}')"
                    class="inline-flex items-center gap-1.5 rounded-full border px-4 py-2 text-sm font-medium transition"
                    :class="cause === '{{ $cause }}' ? 'border-brand-500 bg-brand-500 text-white' : 'border-themed text-body hover:border-brand-300'">
                    <x-icon :name="$meta['icon']" :size="15" />
                    <span x-text="$t('causes.{{ $cause }}')"></span>
                </button>
            @endforeach
        </div>

        {{-- Empty --}}
        <template x-if="visible.length === 0">
            <div class="mt-10 flex flex-col items-center justify-center rounded-2xl border border-dashed border-themed py-16 text-center">
                <span class="flex h-14 w-14 items-center justify-center rounded-full bg-gray-100 text-muted dark:bg-gray-800">
                    <x-icon name="target" :size="26" />
                </span>
                <h3 class="mt-4 font-semibold text-heading" x-text="$t('campaigns.emptyTitle')"></h3>
                <p class="mt-1 text-sm text-muted" x-text="$t('campaigns.emptyDesc')"></p>
            </div>
        </template>

        {{-- Grid --}}
        <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3" x-show="visible.length > 0">
            <template x-for="c in visible" :key="c.id">
                <article class="surface-card group flex flex-col overflow-hidden rounded-2xl border shadow-theme-sm transition hover:shadow-theme-md">
                    <a :href="`/campanhas/${c.slug}`" class="relative block aspect-[16/10] overflow-hidden">
                        <img :src="c.image" :alt="c.title" loading="lazy" class="h-full w-full object-cover transition duration-300 group-hover:scale-105" />
                        <span class="absolute left-3 top-3 inline-flex items-center gap-1.5 rounded-full bg-white/90 px-2.5 py-1 text-xs font-medium text-heading backdrop-blur dark:bg-gray-900/80">
                            <span :style="`color: ${meta(c.cause).color}`">
                                <span x-html="''"></span>
                            </span>
                            <span x-text="$t('causes.' + c.cause)"></span>
                        </span>
                    </a>
                    <div class="flex flex-1 flex-col p-5">
                        <a :href="`/campanhas/${c.slug}`">
                            <h3 class="text-lg font-semibold text-heading transition group-hover:text-brand-600" x-text="c.title"></h3>
                        </a>
                        <p class="mt-2 line-clamp-2 flex-1 text-sm text-muted" x-text="c.description"></p>
                        <div class="mt-4">
                            <div class="flex items-end justify-between gap-2">
                                <span class="text-base font-bold text-heading" x-text="$currency(c.raised)"></span>
                                <span class="text-xs text-muted" x-text="$t('campaign.ofGoal', { goal: $currency(c.goal) })"></span>
                            </div>
                            <div class="mt-2 h-1.5 w-full overflow-hidden rounded-full bg-gray-100 dark:bg-gray-800">
                                <div class="h-full rounded-full bg-brand-500 transition-all" :class="window.ngHelpers.goalProgress(c) >= 100 ? 'bg-success-500' : 'bg-brand-500'" :style="`width: ${window.ngHelpers.goalProgress(c)}%`"></div>
                            </div>
                            <div class="mt-2 flex items-center justify-between text-xs">
                                <span class="font-medium text-brand-600 dark:text-brand-400" x-text="$t('campaign.percentRaised', { pct: window.ngHelpers.goalProgress(c) })"></span>
                                <span class="text-muted" x-text="$t('campaign.donorsCount', { count: c.donors })"></span>
                            </div>
                        </div>
                        <a :href="`/doar?c=${c.slug}`" class="mt-5 inline-flex h-10 items-center justify-center gap-2 rounded-lg bg-brand-500 text-sm font-medium text-white transition hover:bg-brand-600">
                            <x-icon name="heart" :size="16" :strokeWidth="2.2" />
                            <span x-text="$t('common.donateNow')"></span>
                        </a>
                    </div>
                </article>
            </template>
        </div>
    </div>
</x-layout.public>
