<x-layout.public :pageTitle="$pageTitle ?? null">
    @if (!$campaign)
        <div class="mx-auto max-w-3xl px-4 py-20">
            <div class="flex flex-col items-center justify-center rounded-2xl border border-dashed border-themed py-16 text-center">
                <span class="flex h-14 w-14 items-center justify-center rounded-full bg-gray-100 text-muted dark:bg-gray-800">
                    <x-icon name="target" :size="26" />
                </span>
                <h3 class="mt-4 font-semibold text-heading" x-text="$t('campaign.notFound')"></h3>
                <p class="mt-1 text-sm text-muted" x-text="$t('campaign.notFoundDesc')"></p>
                <a href="{{ route('campaigns') }}" class="mt-5 rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white hover:bg-brand-600" x-text="$t('nav.campaigns')"></a>
            </div>
        </div>
    @else
        @php($meta = \App\Support\NgData::causeMeta()[$campaign['cause']])
        @php($recentDonors = \App\Support\NgData::campaignDonors($campaign['id']))
        @php($donors = collect(\App\Support\NgData::donors())->keyBy('id'))
        @php($presets = [25, 50, 100, 250, 500])
        <div class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8"
            x-data="{
                amount: $store.donate.amount || 100,
                recurrence: 'unica',
                presets: {{ \Illuminate\Support\Js::from($presets) }},
                get isPreset() { return this.presets.includes(this.amount); },
                goDonate() {
                    $store.donate.start({ amount: this.amount, recurrence: this.recurrence, campaignId: {{ $campaign['id'] }} });
                    window.location.href = '/doar?c={{ $campaign['slug'] }}';
                },
            }">
            {{-- Breadcrumb --}}
            <nav aria-label="Breadcrumb">
                <ol class="flex flex-wrap items-center gap-1.5 text-sm">
                    <li class="flex items-center gap-1.5">
                        <a href="{{ route('campaigns') }}" class="inline-flex items-center gap-1.5 text-muted transition hover:text-brand-600">
                            <x-icon name="target" :size="14" /><span x-text="$t('nav.campaigns')"></span>
                        </a>
                        <x-icon name="chevron-right" :size="14" class="text-gray-400" />
                    </li>
                    <li class="font-medium text-heading">{{ $campaign['title'] }}</li>
                </ol>
            </nav>

            <div class="mt-6 grid gap-8 lg:grid-cols-[1.6fr_1fr]">
                {{-- Main --}}
                <div>
                    <div class="relative overflow-hidden rounded-2xl">
                        <img src="{{ $campaign['image'] }}" alt="{{ $campaign['title'] }}" class="aspect-[16/9] w-full object-cover" />
                        <span class="absolute left-4 top-4 inline-flex items-center gap-1.5 rounded-full bg-white/90 px-3 py-1.5 text-xs font-medium text-heading backdrop-blur dark:bg-gray-900/80">
                            <span style="color: {{ $meta['color'] }}"><x-icon :name="$meta['icon']" :size="14" :strokeWidth="2.2" /></span>
                            <span x-text="$t('causes.{{ $campaign['cause'] }}')"></span>
                        </span>
                    </div>

                    <div class="mt-6 flex items-center gap-3">
                        <h1 class="text-2xl font-bold text-heading sm:text-3xl">{{ $campaign['title'] }}</h1>
                        <x-ngo.status-pill :status="$campaign['status']" kind="campaignStatus" />
                    </div>

                    <div class="mt-3 flex flex-wrap items-center gap-4 text-sm text-muted">
                        <span class="inline-flex items-center gap-1.5">
                            <x-icon name="calendar" :size="15" />
                            <span x-text="$t('campaign.deadline', { date: $date('{{ $campaign['deadline'] }}') })"></span>
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <x-icon name="users" :size="15" />
                            <span x-text="$t('campaign.donorsCount', { count: {{ $campaign['donors'] }} })"></span>
                        </span>
                    </div>

                    <div class="mt-6 text-body">
                        <h2 class="text-lg font-semibold text-heading" x-text="$t('campaign.aboutTitle')"></h2>
                        <p class="mt-2 leading-relaxed text-muted">{{ $campaign['description'] }}</p>
                        <p class="mt-3 leading-relaxed text-muted" x-text="$t('campaign.placeholderText')"></p>
                    </div>

                    {{-- Recent donors --}}
                    <div class="mt-8">
                        <h2 class="text-lg font-semibold text-heading" x-text="$t('campaign.recentDonors')"></h2>
                        @if (count($recentDonors) === 0)
                            <p class="mt-3 text-sm text-muted" x-text="$t('campaign.noDonors')"></p>
                        @else
                            <ul class="mt-4 space-y-3">
                                @foreach ($recentDonors as $d)
                                    <li class="surface-card flex items-center gap-3 rounded-xl border p-3">
                                        <x-ui.avatar name="{{ $d['donorName'] }}" size="sm" />
                                        <span class="flex-1 text-sm font-medium text-heading">{{ $d['donorName'] }}</span>
                                        <span class="text-sm font-semibold text-brand-600 dark:text-brand-400" x-text="$currency({{ $d['amount'] }})"></span>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </div>

                {{-- Donate sidebar --}}
                <aside>
                    <div class="surface-card sticky top-24 rounded-2xl border p-6 shadow-theme-sm">
                        <x-ngo.goal-progress :raised="$campaign['raised']" :goal="$campaign['goal']" :donors="$campaign['donors']" />

                        <div class="mt-6 border-t border-themed pt-6">
                            <h2 class="text-base font-semibold text-heading" x-text="$t('campaign.supportTitle')"></h2>
                            <div class="mt-4 space-y-5">
                                {{-- Amount presets --}}
                                <div>
                                    <p class="mb-2 text-sm font-medium text-heading" x-text="$t('donate.chooseAmount')"></p>
                                    <div class="grid grid-cols-3 gap-2">
                                        <template x-for="v in presets" :key="v">
                                            <button type="button" @click="amount = v"
                                                class="focus-ring rounded-lg border py-2.5 text-sm font-semibold transition"
                                                :class="amount === v ? 'border-brand-500 bg-brand-50 text-brand-600 dark:bg-brand-500/10' : 'border-themed text-body hover:border-brand-300'"
                                                x-text="$currency(v)"></button>
                                        </template>
                                    </div>
                                </div>
                                {{-- Custom --}}
                                <div>
                                    <label class="mb-2 block text-sm font-medium text-heading" x-text="$t('donate.customAmount')"></label>
                                    <div class="relative">
                                        <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-muted"><x-icon name="dollar" :size="18" /></span>
                                        <input type="number" min="1" :value="isPreset ? '' : (amount || '')" @input="amount = Math.max(0, Number($event.target.value))"
                                            :placeholder="$t('donate.customPlaceholder')"
                                            class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent pl-10 pr-3 text-sm text-body" />
                                    </div>
                                </div>
                                {{-- Frequency --}}
                                <div>
                                    <p class="mb-2 text-sm font-medium text-heading" x-text="$t('donate.frequency')"></p>
                                    <div class="grid grid-cols-2 gap-2">
                                        <template x-for="r in ['unica', 'recorrente']" :key="r">
                                            <button type="button" @click="recurrence = r"
                                                class="focus-ring flex items-center justify-center gap-2 rounded-lg border py-2.5 text-sm font-medium transition"
                                                :class="recurrence === r ? 'border-brand-500 bg-brand-50 text-brand-600 dark:bg-brand-500/10' : 'border-themed text-body hover:border-brand-300'">
                                                <span x-text="$t('donate.' + r)"></span>
                                            </button>
                                        </template>
                                    </div>
                                    <p x-show="recurrence === 'recorrente'" x-cloak class="mt-2 text-xs text-muted" x-text="$t('donate.recurringHint')"></p>
                                </div>
                            </div>
                            <button type="button" @click="goDonate()"
                                @disabled($campaign['status'] !== 'ativa')
                                :disabled="amount <= 0 || {{ $campaign['status'] !== 'ativa' ? 'true' : 'false' }}"
                                class="mt-5 flex h-12 w-full items-center justify-center gap-2 rounded-lg bg-brand-500 text-sm font-semibold text-white transition hover:bg-brand-600 disabled:cursor-not-allowed disabled:opacity-50">
                                <x-icon name="heart" :size="18" :strokeWidth="2.2" />
                                @if ($campaign['status'] === 'ativa')
                                    <span x-text="$t('campaign.donateAmount', { amount: $currency(amount) })"></span>
                                @else
                                    <span x-text="$t('campaign.closed')"></span>
                                @endif
                            </button>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    @endif
</x-layout.public>
