<x-layout.public :pageTitle="$pageTitle ?? null">
    @php($values = [['icon' => 'shield-check', 'key' => 'transparency'], ['icon' => 'hand-heart', 'key' => 'solidarity'], ['icon' => 'sprout', 'key' => 'impact'], ['icon' => 'users', 'key' => 'community']])
    @php
    $ngPeople = ['1500648767791-00dcc994a43e','1494790108377-be9c29b29330','1507003211169-0a1dd7228f2d','1438761681033-6461ffad8d80'];
    $ngAv = fn(int $i) => "https://images.unsplash.com/photo-{$ngPeople[$i]}?w=160&h=160&fit=crop&q=70&auto=format";
    $team = [['name' => 'Marina Lopes', 'roleKey' => 'director', 'seed' => 'team1', 'avatar' => $ngAv(0)], ['name' => 'Rafael Souza', 'roleKey' => 'programs', 'seed' => 'team2', 'avatar' => $ngAv(1)], ['name' => 'Camila Dias', 'roleKey' => 'finance', 'seed' => 'team3', 'avatar' => $ngAv(2)], ['name' => 'Bruno Antunes', 'roleKey' => 'volunteers', 'seed' => 'team4', 'avatar' => $ngAv(3)]];
    @endphp

    <section class="bg-gradient-to-b from-brand-50/60 to-transparent dark:from-brand-500/5">
        <div class="mx-auto max-w-4xl px-4 py-16 text-center sm:px-6 lg:px-8">
            <h1 class="text-3xl font-bold text-heading sm:text-4xl" x-text="$t('about.title')"></h1>
            <p class="mt-4 text-lg text-muted" x-text="$t('about.lead')"></p>
        </div>
    </section>

    <section class="mx-auto max-w-6xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="grid gap-8 lg:grid-cols-2">
            <div class="surface-card rounded-2xl border p-8">
                <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15"><x-icon name="target" :size="24" /></span>
                <h2 class="mt-4 text-xl font-bold text-heading" x-text="$t('about.missionTitle')"></h2>
                <p class="mt-2 text-muted" x-text="$t('about.missionText')"></p>
            </div>
            <div class="surface-card rounded-2xl border p-8">
                <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-success-50 text-success-600 dark:bg-success-500/15"><x-icon name="globe" :size="24" /></span>
                <h2 class="mt-4 text-xl font-bold text-heading" x-text="$t('about.visionTitle')"></h2>
                <p class="mt-2 text-muted" x-text="$t('about.visionText')"></p>
            </div>
        </div>

        <h2 class="mt-16 text-center text-2xl font-bold text-heading" x-text="$t('about.valuesTitle')"></h2>
        <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($values as $v)
                <div class="surface-card rounded-2xl border p-6 text-center">
                    <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15"><x-icon :name="$v['icon']" :size="22" /></span>
                    <h3 class="mt-4 font-semibold text-heading" x-text="$t('about.values.{{ $v['key'] }}.title')"></h3>
                    <p class="mt-1.5 text-sm text-muted" x-text="$t('about.values.{{ $v['key'] }}.text')"></p>
                </div>
            @endforeach
        </div>

        <h2 class="mt-16 text-center text-2xl font-bold text-heading" x-text="$t('about.teamTitle')"></h2>
        <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($team as $m)
                <div class="surface-card rounded-2xl border p-6 text-center">
                    <img src="{{ $m['avatar'] }}" alt="{{ $m['name'] }}" class="mx-auto h-20 w-20 rounded-full object-cover" loading="lazy" />
                    <h3 class="mt-4 font-semibold text-heading">{{ $m['name'] }}</h3>
                    <p class="text-sm text-muted" x-text="$t('about.roles.{{ $m['roleKey'] }}')"></p>
                </div>
            @endforeach
        </div>

        <div class="mt-16 rounded-3xl bg-brand-500 p-10 text-center text-white">
            <h2 class="text-2xl font-bold" x-text="$t('about.ctaTitle')"></h2>
            <p class="mt-2 text-white/80" x-text="$t('about.ctaText')"></p>
            <a href="{{ route('donate') }}" class="mt-6 inline-flex h-11 items-center gap-2 rounded-lg bg-white px-6 text-sm font-semibold text-brand-600 transition hover:bg-brand-50">
                <x-icon name="heart" :size="16" :strokeWidth="2.2" /><span x-text="$t('common.donateNow')"></span>
            </a>
        </div>
    </section>
</x-layout.public>
