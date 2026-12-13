<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Achwan Anwar Hakim')</title>
    @php
        $metaDescription = trim($__env->yieldContent('description')) ?: 'Portfolio Achwan Anwar Hakim, UI/UX designer dan full-stack web developer (TRPL UGM).';
        $metaImage = trim($__env->yieldContent('og_image')) ?: asset('images/achwan.jpg');
    @endphp
    <meta name="description" content="{{ $metaDescription }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="achwan.dev">
    <meta property="og:title" content="@yield('title', 'Achwan Anwar Hakim')">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ $metaImage }}">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700|jetbrains-mono:400,500&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col">

    @include('layouts.navbar')

    <main class="container-page flex-1 py-12">
        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        @yield('content')
    </main>

    @include('layouts.footer')

</body>
</html>
