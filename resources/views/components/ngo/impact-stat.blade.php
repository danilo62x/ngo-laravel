@props([
    'value' => '',
    'label' => '',
    'icon' => 'hand-heart',
])
{{-- Big number + label, public site impact section. $value/$label are Alpine expressions (x-text). --}}
<div class="flex flex-col items-center text-center">
    <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
        <x-icon :name="$icon" :size="26" />
    </span>
    <span class="mt-4 text-3xl font-bold text-heading sm:text-4xl" x-text="{{ $value }}"></span>
    <span class="mt-1 text-sm text-muted" x-text="{{ $label }}"></span>
</div>
