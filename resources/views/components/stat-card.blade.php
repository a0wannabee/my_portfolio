@props(['label', 'value', 'color' => '#2563eb'])

{{-- Kartu statistik: warna garis atas dan angka mengikuti prop color --}}
<div {{ $attributes->merge(['class' => 'stat-card']) }} style="border-top-color: {{ $color }};">
    <div class="stat-card-label">{{ $label }}</div>
    <div class="stat-card-value" style="color: {{ $color }};">{{ $value }}</div>
</div>
