<nav class="site-nav" x-data="{ open: false }" @keydown.escape.window="open = false">
    <div class="container-page flex h-14 items-center justify-between gap-4">
        <a href="{{ route('home') }}" class="shrink-0 font-mono text-sm font-medium no-underline">achwan.dev</a>

        <button type="button" class="nav-toggle md:hidden" @click="open = ! open" :aria-expanded="open" aria-controls="nav-menu" aria-label="Buka menu">
            <svg x-show="! open" width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M3 6h14M3 10h14M3 14h14"/></svg>
            <svg x-show="open" x-cloak width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M5 5l10 10M15 5L5 15"/></svg>
        </button>

        <ul id="nav-menu" class="nav-menu" :class="open ? 'is-open' : ''">
            <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a></li>
            <li><a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">About</a></li>
            <li><a href="{{ route('education') }}" class="{{ request()->routeIs('education') ? 'active' : '' }}">Education</a></li>
            <li><a href="{{ route('experience') }}" class="{{ request()->routeIs('experience') ? 'active' : '' }}">Experience</a></li>
            <li><a href="{{ route('portfolio.index') }}" class="{{ request()->routeIs('portfolio.*') ? 'active' : '' }}">Projects</a></li>
            <li><a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Contact</a></li>

            {{-- Bagian kanan: nama user + logout kalau sudah login, tombol login kalau belum --}}
            @auth
                <li><a href="{{ route('post.dashboard') }}" class="{{ request()->routeIs('post.*') && ! request()->routeIs('post.profile.saya') ? 'active' : '' }}">Dashboard</a></li>
                <li>
                    <a href="{{ route('post.profile.saya') }}" class="nav-user {{ request()->routeIs('post.profile.saya') ? 'active' : '' }}">{{ Auth::user()->name }}</a>
                </li>
                <li>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="nav-button">Logout</button>
                    </form>
                </li>
            @endauth

            @guest
                <li><a href="{{ route('login') }}" class="nav-button">Login</a></li>
            @endguest
        </ul>
    </div>
</nav>
