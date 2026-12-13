@props(['color' => 'blue'])

{{-- Kotak seleksi ala Figma: garis putus-putus dengan handle berwarna di sudut dan tengah sisi --}}
<div {{ $attributes->merge(['class' => "select-frame frame-{$color}"]) }}>
    <i class="h-tl"></i><i class="h-tc"></i><i class="h-tr"></i>
    <i class="h-ml"></i><i class="h-mr"></i>
    <i class="h-bl"></i><i class="h-bc"></i><i class="h-br"></i>
    {{ $slot }}
</div>
