@props([
    'raised' => 0,
    'goal' => 0,
    'donors' => null,
    'size' => 'md',
    'showLabels' => true,
])
{{-- Donation goal progress bar with raised / goal figures (mirrors GoalProgress.tsx). --}}
@php($pct = $goal > 0 ? min(100, (int) round(($raised / $goal) * 100)) : 0)
@php($complete = $pct >= 100)
<div>
    @if ($showLabels)
        <div class="flex items-end justify-between gap-2">
            <span class="font-bold text-heading {{ $size === 'sm' ? 'text-base' : 'text-lg' }}" x-text="$currency({{ $raised }})"></span>
            <span class="text-xs text-muted" x-text="$t('campaign.ofGoal', { goal: $currency({{ $goal }}) })"></span>
        </div>
    @endif
    <div class="mt-2 w-full overflow-hidden rounded-full bg-gray-100 dark:bg-gray-800 {{ $size === 'sm' ? 'h-1.5' : 'h-2.5' }}">
        <div class="h-full rounded-full transition-all {{ $complete ? 'bg-success-500' : 'bg-brand-500' }}" style="width: {{ $pct }}%"></div>
    </div>
    @if ($showLabels)
        <div class="mt-2 flex items-center justify-between text-xs">
            <span class="font-medium text-brand-600 dark:text-brand-400" x-text="$t('campaign.percentRaised', { pct: {{ $pct }} })"></span>
            @if (!is_null($donors))
                <span class="text-muted" x-text="$t('campaign.donorsCount', { count: {{ $donors }} })"></span>
            @endif
        </div>
    @endif
</div>
