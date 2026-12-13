@extends('layouts.app')

@section('title', 'Projects - Portfolio')

@section('content')
    <p class="label-mono mb-4">Projects</p>
    <h1>Projects</h1>

    {{-- Form GET: semua pilihan masuk ke URL sebagai query string --}}
    <form method="GET" action="{{ route('portfolio.index') }}" class="filter-bar">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari project...">

        <select name="category">
            <option value="">Kategori</option>
            @foreach ($categories as $c)
                <option value="{{ $c->slug }}" @selected(request('category') === $c->slug)>{{ $c->name }}</option>
            @endforeach
        </select>

        <select name="technology">
            <option value="">Teknologi</option>
            @foreach ($technologies as $t)
                <option value="{{ $t->slug }}" @selected(request('technology') === $t->slug)>{{ $t->name }}</option>
            @endforeach
        </select>

        <select name="sort">
            <option value="terbaru" @selected(request('sort', 'terbaru') === 'terbaru')>Terbaru</option>
            <option value="terlama" @selected(request('sort') === 'terlama')>Terlama</option>
            <option value="az" @selected(request('sort') === 'az')>Judul A-Z</option>
            <option value="tanggal" @selected(request('sort') === 'tanggal')>Tanggal project</option>
        </select>

        <button type="submit" class="btn btn-primary">Cari</button>
        @if (request()->hasAny(['search', 'category', 'technology', 'sort']))
            <a href="{{ route('portfolio.index') }}" class="btn btn-secondary">Reset</a>
        @endif
    </form>

    <p class="result-count">{{ $projects->total() }} hasil ditemukan</p>

    <div class="project-grid">
        @forelse ($projects as $project)
            <div class="project-card">
                @if ($project->thumbnail)
                    <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="{{ $project->title }}" class="project-card-img">
                @endif
                <div class="project-card-body">
                    <h2><a href="{{ route('portfolio.show', $project) }}">{{ $project->title }}</a></h2>
                    <p class="project-card-meta">
                        {{ $project->category?->name ?? 'Tanpa kategori' }}
                        @if ($project->project_date)
                            &middot; {{ $project->project_date->format('d M Y') }}
                        @endif
                    </p>
                    <p>{{ $project->short_description ?? Str::limit($project->description, 90) }}</p>
                    <div class="tech-list">
                        @foreach ($project->technologies as $tech)
                            <span class="tech-badge">{{ $tech->name }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
        @empty
            <p class="col-span-full bg-white p-6">Tidak ada project yang cocok.</p>
        @endforelse
    </div>

    {{ $projects->links('vendor.pagination.portfolio') }}
@endsection
