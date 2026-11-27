@props([
    'value' => 0,
    'color' => 'brand',
    'height' => 'md',
])
{{-- Generic 0..100 progress bar (budget / project completion). Accepts an Alpine expression or literal in :value via x-data wrappers; here value is a numeric literal. --}}
@php($fill = ['brand' => 'bg-brand-500', 'success' => 'bg-success-500', 'warning' => 'bg-warning-500'][$color] ?? 'bg-brand-500')
@php($pct = max(0, min(100, (int) $value)))
<div class="w-full overflow-hidden rounded-full bg-gray-100 dark:bg-gray-800 {{ $height === 'sm' ? 'h-1.5' : 'h-2' }}">
    <div class="h-full rounded-full transition-all {{ $fill }}" style="width: {{ $pct }}%"></div>
</div>
