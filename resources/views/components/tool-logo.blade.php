@props(['name'])

@switch($name)
    @case('figma')
        <svg {{ $attributes }} viewBox="0 0 38 57" aria-label="Figma">
            <path fill="#1abcfe" d="M19 28.5a9.5 9.5 0 1 1 19 0 9.5 9.5 0 0 1-19 0z"/>
            <path fill="#0acf83" d="M0 47.5A9.5 9.5 0 0 1 9.5 38H19v9.5a9.5 9.5 0 1 1-19 0z"/>
            <path fill="#ff7262" d="M19 0v19h9.5a9.5 9.5 0 1 0 0-19H19z"/>
            <path fill="#f24e1e" d="M0 9.5A9.5 9.5 0 0 0 9.5 19H19V0H9.5A9.5 9.5 0 0 0 0 9.5z"/>
            <path fill="#a259ff" d="M0 28.5A9.5 9.5 0 0 0 9.5 38H19V19H9.5A9.5 9.5 0 0 0 0 28.5z"/>
        </svg>
        @break

    @case('vscode')
        <svg {{ $attributes }} viewBox="0 0 100 100" aria-label="Visual Studio Code">
            <path fill="#0065a9" d="M96.5 10.8 75.9.9a6.2 6.2 0 0 0-7.1 1.2L29.4 38 12.2 25a4.2 4.2 0 0 0-5.3.2l-5.5 5a4.2 4.2 0 0 0 0 6.2L16.3 50 1.4 63.6a4.2 4.2 0 0 0 0 6.2l5.5 5a4.2 4.2 0 0 0 5.3.2l17.2-13 39.4 35.9a6.2 6.2 0 0 0 7.1 1.2l20.6-9.9a6.2 6.2 0 0 0 3.5-5.6V16.4a6.2 6.2 0 0 0-3.5-5.6z"/>
            <path fill="#007acc" d="M75 72.7 45.1 50 75 27.3v45.4z"/>
            <path fill="#1f9cf0" d="M96.5 10.8 75.9.9a6.2 6.2 0 0 0-7.1 1.2L29.4 38 45.1 50 75 27.3v45.4L45.1 50 29.4 62l39.4 35.9a6.2 6.2 0 0 0 7.1 1.2l20.6-9.9a6.2 6.2 0 0 0 3.5-5.6V16.4a6.2 6.2 0 0 0-3.5-5.6z" opacity=".55"/>
        </svg>
        @break

    @case('antigravity')
        <svg {{ $attributes }} viewBox="0 0 64 64" aria-label="Antigravity">
            <defs>
                <linearGradient id="ag-grad" x1="0" y1="1" x2="1" y2="0">
                    <stop offset="0" stop-color="#4285f4"/>
                    <stop offset=".4" stop-color="#9b72cb"/>
                    <stop offset=".7" stop-color="#d96570"/>
                    <stop offset="1" stop-color="#fbbc04"/>
                </linearGradient>
            </defs>
            <path fill="url(#ag-grad)" d="M32 6c-4 0-6.5 3-9 9L8 52c-1.5 3.6 2.6 6.4 5.3 3.7C19 50 24.6 44 32 44s13 6 18.7 11.7c2.7 2.7 6.8-.1 5.3-3.7L41 15c-2.5-6-5-9-9-9z"/>
        </svg>
        @break

    @case('android-studio')
        <svg {{ $attributes }} viewBox="0 0 64 64" aria-label="Android Studio">
            <path fill="#3ddc84" d="M12 40a20 20 0 0 1 40 0z"/>
            <path stroke="#3ddc84" stroke-width="3" stroke-linecap="round" d="m19 22-5-8m31 8 5-8"/>
            <circle cx="24" cy="32" r="2.6" fill="#fff"/>
            <circle cx="40" cy="32" r="2.6" fill="#fff"/>
            <path fill="#4285f4" d="M14 44h36a3 3 0 0 1 3 3v3a3 3 0 0 1-3 3H14a3 3 0 0 1-3-3v-3a3 3 0 0 1 3-3z"/>
            <path fill="#fff" opacity=".7" d="M18 47h4v3h-4zm8 0h4v3h-4zm8 0h4v3h-4zm8 0h4v3h-4z"/>
        </svg>
        @break
@endswitch
