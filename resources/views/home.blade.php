@extends('layouts.app')

@section('title', 'Home - Portfolio')

@section('content')
    <h1>Selamat Datang di Portfolio Saya</h1>
    <p>Halo, saya Achwan Anwar Hakim. Saya adalah mahasiswa Software Engineering yang tertarik pada pengembangan perangkat lunak, desain, dan teknologi.</p>

    <h2>Project Unggulan</h2>
    <div class="project-grid">
        @forelse ($featured as $project)
            <div class="project-card">
                @if ($project->thumbnail)
                    <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="{{ $project->title }}" class="project-card-img">
                @endif
                <div class="project-card-body">
                    <h2><a href="{{ route('portfolio.show', $project) }}">{{ $project->title }}</a></h2>
                    <p class="project-card-meta">{{ $project->category?->name ?? 'Tanpa kategori' }}</p>
                    <p>{{ $project->short_description ?? Str::limit($project->description, 90) }}</p>
                </div>
            </div>
        @empty
            <p>Belum ada project unggulan.</p>
        @endforelse
    </div>

    <h2>Skill</h2>
    <ul>
        @foreach ($skills as $skill)
            <li>{{ $skill->name }}: {{ $skill->level }}%</li>
        @endforeach
    </ul>
@endsection
