<x-layout.public :pageTitle="$pageTitle ?? null">
    @php($campaigns = \App\Support\NgData::campaigns())
    @php($featured = array_slice(array_values(array_filter($campaigns, fn ($c) => ($c['featured'] ?? false) && $c['status'] === 'ativa')), 0, 3))
    @php($totalRaised = array_sum(array_map(fn ($c) => $c['raised'], $campaigns)))
    @php($donors = \App\Support\NgData::donors())
    @php($projects = \App\Support\NgData::projects())
    @php($testimonials = \App\Support\NgData::testimonials())
    @php($howSteps = [['icon' => 'target', 'key' => 'choose'], ['icon' => 'hand-heart', 'key' => 'donate'], ['icon' => 'sprout', 'key' => 'transform']])

    {{-- Hero --}}
    <section class="relative overflow-hidden">
        <div class="absolute inset-0 -z-10 bg-gradient-to-br from-brand-50 via-white to-success-50/40 dark:from-brand-500/10 dark:via-gray-dark dark:to-success-500/5"></div>
        <div class="mx-auto grid max-w-7xl items-center gap-12 px-4 py-20 sm:px-6 lg:grid-cols-2 lg:py-28 lg:px-8">
            <div>
                <span class="inline-flex items-center gap-2 rounded-full bg-brand-50 px-3 py-1 text-xs font-medium text-brand-600 dark:bg-brand-500/15">
                    <x-icon name="hand-heart" :size="14" />
                    <span x-text="$t('home.badge')"></span>
                </span>
                <h1 class="mt-5 text-4xl font-bold leading-tight text-heading sm:text-5xl" x-text="$t('home.heroTitle')"></h1>
                <p class="mt-5 text-lg text-muted" x-text="$t('home.heroSubtitle')"></p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('donate') }}" class="inline-flex h-12 items-center gap-2 rounded-lg bg-brand-500 px-6 text-sm font-semibold text-white transition hover:bg-brand-600">
                        <x-icon name="heart" :size="18" :strokeWidth="2.2" />
                        <span x-text="$t('common.donateNow')"></span>
                    </a>
                    <a href="{{ route('campaigns') }}" class="inline-flex h-12 items-center gap-2 rounded-lg border border-themed px-6 text-sm font-semibold text-body transition hover:bg-white dark:hover:bg-gray-800">
                        <span x-text="$t('home.exploreCampaigns')"></span>
                        <x-icon name="arrow-right" :size="16" />
                    </a>
                </div>
            </div>
            <div class="relative">
                <img src="https://images.unsplash.com/photo-1469571486292-0ba58a3f068b?w=720&h=560&fit=crop&q=70&auto=format" alt="" class="w-full rounded-3xl object-cover shadow-theme-xl" loading="lazy" />
                <div class="surface-card absolute -bottom-6 -left-6 hidden rounded-2xl border p-5 shadow-theme-lg sm:block">
                    <p class="text-2xl font-bold text-brand-600" x-text="$compact({{ $totalRaised }})"></p>
                    <p class="text-xs text-muted" x-text="$t('home.totalRaised')"></p>
                </div>
            </div>
        </div>
    </section>

    {{-- Impact --}}
    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 gap-8 lg:grid-cols-4">
            <x-ngo.impact-stat icon="hand-heart" value="$compact({{ $totalRaised }})" label="$t('home.impact.raised')" />
            <x-ngo.impact-stat icon="users" value="'{{ count($donors) }}+'" label="$t('home.impact.donors')" />
            <x-ngo.impact-stat icon="target" value="{{ count($campaigns) }}" label="$t('home.impact.campaigns')" />
            <x-ngo.impact-stat icon="sprout" value="{{ count($projects) }}" label="$t('home.impact.projects')" />
        </div>
    </section>

    {{-- Featured campaigns --}}
    <section class="bg-gray-50/60 dark:bg-white/[0.02]">
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
            <div class="flex items-end justify-between">
                <div>
                    <h2 class="text-2xl font-bold text-heading sm:text-3xl" x-text="$t('home.featuredTitle')"></h2>
                    <p class="mt-2 text-muted" x-text="$t('home.featuredSubtitle')"></p>
                </div>
                <a href="{{ route('campaigns') }}" class="hidden text-sm font-medium text-brand-600 hover:text-brand-700 sm:block" x-text="$t('common.viewAll')"></a>
            </div>
            <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($featured as $c)
                    <x-ngo.campaign-card :campaign="$c" />
                @endforeach
            </div>
        </div>
    </section>

    {{-- How to help --}}
    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <h2 class="text-center text-2xl font-bold text-heading sm:text-3xl" x-text="$t('home.howTitle')"></h2>
        <div class="mt-10 grid gap-6 md:grid-cols-3">
            @foreach ($howSteps as $i => $s)
                <div class="relative surface-card rounded-2xl border p-8 text-center">
                    <span class="absolute right-5 top-5 text-4xl font-bold text-gray-100 dark:text-gray-800">{{ $i + 1 }}</span>
                    <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                        <x-icon :name="$s['icon']" :size="26" />
                    </span>
                    <h3 class="mt-5 text-lg font-semibold text-heading" x-text="$t('home.how.{{ $s['key'] }}.title')"></h3>
                    <p class="mt-2 text-sm text-muted" x-text="$t('home.how.{{ $s['key'] }}.text')"></p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Testimonials --}}
    <section class="bg-gray-50/60 dark:bg-white/[0.02]">
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
            <h2 class="text-center text-2xl font-bold text-heading sm:text-3xl" x-text="$t('home.testimonialsTitle')"></h2>
            <div class="mt-10 grid gap-6 md:grid-cols-3">
                @foreach ($testimonials as $tm)
                    <figure class="surface-card rounded-2xl border p-6">
                        <x-icon name="quote" :size="28" class="text-brand-200 dark:text-brand-500/40" />
                        <blockquote class="mt-3 text-sm text-body" x-text="$t('{{ $tm['quoteKey'] }}')"></blockquote>
                        <figcaption class="mt-5 flex items-center gap-3">
                            <x-ui.avatar name="{{ $tm['name'] }}" size="sm" />
                            <div>
                                <p class="text-sm font-medium text-heading">{{ $tm['name'] }}</p>
                                <p class="text-xs text-muted" x-text="$t('causes.{{ $tm['role'] }}')"></p>
                            </div>
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="overflow-hidden rounded-3xl bg-brand-500 px-8 py-14 text-center text-white">
            <h2 class="text-3xl font-bold sm:text-4xl" x-text="$t('home.ctaTitle')"></h2>
            <p class="mx-auto mt-3 max-w-xl text-white/80" x-text="$t('home.ctaSubtitle')"></p>
            <a href="{{ route('donate') }}" class="mt-8 inline-flex h-12 items-center gap-2 rounded-lg bg-white px-7 text-sm font-semibold text-brand-600 transition hover:bg-brand-50">
                <x-icon name="heart" :size="18" :strokeWidth="2.2" />
                <span x-text="$t('common.donateNow')"></span>
            </a>
        </div>
    </section>
</x-layout.public>
