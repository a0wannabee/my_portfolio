@props(['label', 'value', 'color' => null])

<div {{ $attributes->merge(['class' => 'stat-card']) }}>
    <div class="stat-card-label">{{ $label }}</div>
    <div class="stat-card-value">{{ $value }}</div>
</div>
