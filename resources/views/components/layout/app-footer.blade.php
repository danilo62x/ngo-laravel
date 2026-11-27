<footer class="border-t border-themed px-4 py-5 md:px-6 2xl:px-10" x-data>
    <div class="mx-auto flex max-w-screen-2xl flex-col items-center justify-between gap-2 text-xs text-muted sm:flex-row">
        <p>© {{ date('Y') }} <span x-text="$t('brand')"></span>. <span x-text="$t('footer.rights')"></span></p>
        <div class="flex items-center gap-4">
            <a href="{{ route('transparency') }}" class="transition hover:text-brand-600" x-text="$t('nav.transparency')"></a>
            <a href="{{ route('about') }}" class="transition hover:text-brand-600" x-text="$t('nav.about')"></a>
        </div>
    </div>
</footer>
