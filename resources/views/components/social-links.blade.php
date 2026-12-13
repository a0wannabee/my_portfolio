@php
    $links = [
        ['Email', 'mailto:achwananwarhakim01@gmail.com', 'M3 6.5A1.5 1.5 0 0 1 4.5 5h15A1.5 1.5 0 0 1 21 6.5v11a1.5 1.5 0 0 1-1.5 1.5h-15A1.5 1.5 0 0 1 3 17.5v-11zm1.8.3 7.2 5.4 7.2-5.4', 'stroke'],
        ['LinkedIn', 'https://linkedin.com/in/achwan-hakim', 'M4.98 3.5a2.5 2.5 0 1 1 0 5 2.5 2.5 0 0 1 0-5zM3 9.75h4v11H3v-11zm6.5 0h3.8v1.5h.06c.53-1 1.83-2.05 3.77-2.05 4.03 0 4.77 2.65 4.77 6.1v5.45h-4v-4.83c0-1.15-.02-2.63-1.6-2.63-1.6 0-1.85 1.25-1.85 2.55v4.91h-4v-11z', 'fill'],
        ['GitHub', 'https://github.com/a0wannabee', 'M12 2a10 10 0 0 0-3.16 19.49c.5.09.68-.22.68-.48v-1.7c-2.78.6-3.37-1.34-3.37-1.34-.45-1.16-1.11-1.47-1.11-1.47-.91-.62.07-.6.07-.6 1 .07 1.53 1.03 1.53 1.03.89 1.53 2.34 1.09 2.91.83.09-.65.35-1.09.63-1.34-2.22-.25-4.55-1.11-4.55-4.94 0-1.09.39-1.98 1.03-2.68-.1-.25-.45-1.27.1-2.65 0 0 .84-.27 2.75 1.02a9.5 9.5 0 0 1 5 0c1.91-1.29 2.75-1.02 2.75-1.02.55 1.38.2 2.4.1 2.65.64.7 1.03 1.59 1.03 2.68 0 3.84-2.34 4.68-4.57 4.93.36.31.68.92.68 1.85v2.74c0 .27.18.58.69.48A10 10 0 0 0 12 2z', 'fill'],
    ];
@endphp

<ul {{ $attributes->merge(['class' => 'flex flex-wrap items-center gap-2']) }}>
    @foreach ($links as [$label, $href, $path, $mode])
        <li>
            <a href="{{ $href }}" @if (! str_starts_with($href, 'mailto:')) target="_blank" rel="noopener" @endif
               class="social-link" aria-label="{{ $label }}" title="{{ $label }}">
                <svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true"
                     @if ($mode === 'stroke') fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round" @else fill="currentColor" @endif>
                    <path d="{{ $path }}"/>
                </svg>
                <span>{{ $label }}</span>
            </a>
        </li>
    @endforeach
</ul>
