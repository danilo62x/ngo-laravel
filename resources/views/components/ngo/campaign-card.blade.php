@props(['campaign'])
@php($meta = \App\Support\NgData::causeMeta()[$campaign['cause']])
<article class="surface-card group flex flex-col overflow-hidden rounded-2xl border shadow-theme-sm transition hover:shadow-theme-md">
    <a href="{{ route('campaign', $campaign['slug']) }}" class="relative block aspect-[16/10] overflow-hidden">
        <img src="{{ $campaign['image'] }}" alt="{{ $campaign['title'] }}" loading="lazy"
            class="h-full w-full object-cover transition duration-300 group-hover:scale-105" />
        <span class="absolute left-3 top-3 inline-flex items-center gap-1.5 rounded-full bg-white/90 px-2.5 py-1 text-xs font-medium text-heading backdrop-blur dark:bg-gray-900/80">
            <span style="color: {{ $meta['color'] }}"><x-icon :name="$meta['icon']" :size="13" :strokeWidth="2.2" /></span>
            <span x-text="$t('causes.{{ $campaign['cause'] }}')"></span>
        </span>
        <span class="absolute right-3 top-3">
            <x-ngo.status-pill :status="$campaign['status']" kind="campaignStatus" />
        </span>
    </a>

    <div class="flex flex-1 flex-col p-5">
        <a href="{{ route('campaign', $campaign['slug']) }}">
            <h3 class="text-lg font-semibold text-heading transition group-hover:text-brand-600">{{ $campaign['title'] }}</h3>
        </a>
        <p class="mt-2 line-clamp-2 flex-1 text-sm text-muted">{{ $campaign['description'] }}</p>

        <div class="mt-4">
            <x-ngo.goal-progress :raised="$campaign['raised']" :goal="$campaign['goal']" :donors="$campaign['donors']" size="sm" />
        </div>

        <a href="{{ route('donate', ['c' => $campaign['slug']]) }}"
            class="mt-5 inline-flex h-10 items-center justify-center gap-2 rounded-lg bg-brand-500 text-sm font-medium text-white transition hover:bg-brand-600">
            <x-icon name="heart" :size="16" :strokeWidth="2.2" />
            <span x-text="$t('common.donateNow')"></span>
        </a>
    </div>
</article>
