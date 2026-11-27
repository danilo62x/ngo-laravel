<div class="flex items-center justify-between gap-3">
    <button type="button" @click="stepIndex = stepIndex - 1; errors = {}"
        class="flex h-11 items-center gap-2 rounded-lg border border-themed px-5 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800">
        <x-icon name="arrow-left" :size="16" /><span x-text="$t('common.back')"></span>
    </button>
    <button type="submit"
        class="flex h-11 flex-1 items-center justify-center gap-2 rounded-lg bg-brand-500 px-6 text-sm font-medium text-white transition hover:bg-brand-600 sm:flex-none">
        <span x-text="{{ $submitLabel }}"></span><x-icon name="arrow-right" :size="16" />
    </button>
</div>
