<x-layout.blank :pageTitle="$pageTitle ?? null">
    <div class="flex min-h-screen flex-col items-center justify-center px-4 text-center" style="background-color: var(--tx-body-bg)" x-data>
        <p class="text-7xl font-bold text-brand-500">404</p>
        <h1 class="mt-4 text-2xl font-bold text-heading" x-text="$t('notFound.title')"></h1>
        <p class="mt-2 text-muted" x-text="$t('notFound.desc')"></p>
        <a href="{{ route('home') }}" class="mt-8 inline-flex h-11 items-center gap-2 rounded-lg bg-brand-500 px-6 text-sm font-medium text-white transition hover:bg-brand-600">
            <x-icon name="home" :size="16" /><span x-text="$t('notFound.home')"></span>
        </a>
    </div>
</x-layout.blank>
