@extends('post.layouts.app')

@section('title', 'Dashboard - Portfolio')

@section('content')
    <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="label-mono mb-2">Admin</p>
            <h1 class="!mb-1">Dashboard</h1>
            <p class="!mb-0 text-neutral-500">Halo, {{ Auth::user()->name }}. Ringkasan isi portfolio kamu.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('post.projects.create') }}" class="btn btn-primary">+ Project baru</a>
            <a href="{{ route('post.projects.index') }}" class="btn btn-secondary">Kelola project</a>
            <a href="{{ route('post.contacts.index') }}" class="btn btn-secondary">
                Pesan
                @if ($unreadMessages)
                    <span class="rounded-full bg-red-500 px-1.5 text-xs text-white">{{ $unreadMessages }}</span>
                @endif
            </a>
        </div>
    </div>

    {{-- Angka utama --}}
    <div class="mb-3 grid gap-3 md:grid-cols-4">
        <div class="dash-tile frame-blue">
            <p class="dash-tile-label">Projects</p>
            <p class="dash-tile-value">{{ $totalProjects }}</p>
            <div class="mt-3 flex h-1.5 overflow-hidden rounded-full bg-neutral-100">
                @if ($totalProjects)
                    <div class="bg-brand-500" style="width: {{ $publishedProjects / $totalProjects * 100 }}%"></div>
                @endif
            </div>
            <p class="mt-2 text-xs text-neutral-500">{{ $publishedProjects }} published &middot; {{ $draftProjects }} draft</p>
        </div>
        <div class="dash-tile frame-mint">
            <p class="dash-tile-label">Messages</p>
            <p class="dash-tile-value">{{ $totalMessages }}</p>
            <p class="mt-2 text-xs text-neutral-500">{{ $unreadMessages }} belum dibaca</p>
        </div>
        <div class="dash-tile frame-sky">
            <p class="dash-tile-label">Skills</p>
            <p class="dash-tile-value">{{ $totalSkills }}</p>
            <p class="mt-2 text-xs text-neutral-500">{{ $totalTechnologies }} teknologi &middot; {{ $totalCategories }} kategori</p>
        </div>
        <div class="dash-tile {{ $failedJobs ? 'frame-pink' : 'frame-amber' }}">
            <p class="dash-tile-label">Queue</p>
            <p class="dash-tile-value">{{ $pendingJobs }}</p>
            <p class="mt-2 text-xs text-neutral-500">job pending &middot; <span class="{{ $failedJobs ? 'font-semibold text-red-600' : '' }}">{{ $failedJobs }} gagal</span></p>
        </div>
    </div>

    <div class="grid gap-3 md:grid-cols-3">
        {{-- Project per kategori --}}
        <section class="card p-6 md:col-span-2">
            <h2 class="!mt-0 text-lg">Project per Kategori</h2>
            @php $maxCount = max(1, $categories->max('projects_count')); @endphp
            <ul class="space-y-3">
                @foreach ($categories as $category)
                    <li class="grid grid-cols-[9rem_1fr_2rem] items-center gap-3 text-sm">
                        <span class="truncate text-neutral-600">{{ $category->name }}</span>
                        <span class="h-2 overflow-hidden rounded-full bg-neutral-100">
                            <span class="block h-full rounded-full bg-gradient-to-r from-brand-500 to-sky2-500" style="width: {{ $category->projects_count / $maxCount * 100 }}%"></span>
                        </span>
                        <span class="text-right font-mono text-xs">{{ $category->projects_count }}</span>
                    </li>
                @endforeach
            </ul>
        </section>

        {{-- Skill teratas --}}
        <section class="card p-6">
            <h2 class="!mt-0 text-lg">Skill Teratas</h2>
            <ol class="space-y-4">
                @foreach ($topSkills as $skill)
                    <li>
                        <p class="!mb-1 text-sm">{{ $skill->name }}: {{ $skill->level }}%</p>
                        <div class="h-1.5 overflow-hidden rounded-full bg-neutral-100">
                            <div class="h-full rounded-full bg-mint-500" style="width: {{ (int) $skill->level }}%"></div>
                        </div>
                    </li>
                @endforeach
            </ol>
        </section>

        {{-- Status cache --}}
        <section class="card p-6 md:col-span-3">
            <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                <h2 class="!my-0 text-lg">Status Cache</h2>
                <form action="{{ route('post.cache.clear') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-secondary !py-1.5">Bersihkan Cache</button>
                </form>
            </div>
            <ul class="grid gap-2 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($cacheStatus as $key => $ada)
                    <li class="flex items-center justify-between rounded-xl border border-neutral-200 px-3 py-2 text-sm">
                        <span class="font-mono text-xs text-neutral-600">{{ $key }}</span>
                        <span class="rounded-full px-2 py-0.5 text-xs font-medium {{ $ada ? 'bg-mint-50 text-mint-700' : 'bg-neutral-100 text-neutral-500' }}">
                            {{ $ada ? 'Tersimpan' : 'Kosong' }}
                        </span>
                    </li>
                @endforeach
            </ul>
        </section>
    </div>
@endsection
