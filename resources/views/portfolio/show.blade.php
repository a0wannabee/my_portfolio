@extends('layouts.app')

@section('title', $project->title . ' - Portfolio')
@section('description', $project->short_description ?: Str::limit(strip_tags($project->description), 150))
@if ($project->thumbnail)
    @section('og_image', asset('storage/' . $project->thumbnail))
@endif

@section('content')
    <div class="project-public">
        <p class="label-mono mb-4">Project</p>
        <h1>{{ $project->title }}</h1>

        <p class="label-mono">
            Kategori: {{ $project->category?->name ?? '-' }}
            @if($project->technologies->isNotEmpty())
                &middot; Teknologi: {{ $project->technologies->pluck('name')->join(', ') }}
            @endif
            @if($project->project_date)
                &middot; {{ $project->project_date->format('d M Y') }}
            @endif
        </p>

        @if($project->short_description)
            <p><strong>{{ $project->short_description }}</strong></p>
        @endif

        @if($project->thumbnail)
            <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="{{ $project->title }}" class="thumb-lg">
        @endif

        <p class="whitespace-pre-line">{{ $project->description }}</p>

        @if($project->project_url || $project->repository_url)
            <div class="project-links">
                @if($project->project_url)
                    <a href="{{ $project->project_url }}" class="btn btn-primary" target="_blank" rel="noopener">Lihat Project</a>
                @endif
                @if($project->repository_url)
                    <a href="{{ $project->repository_url }}" class="btn btn-secondary" target="_blank" rel="noopener">Repository</a>
                @endif
            </div>
        @endif

        <h2>Gallery</h2>
        @if($project->images->isNotEmpty())
            <div class="gallery-grid">
                @foreach($project->images as $img)
                    <div class="gallery-item">
                        <img src="{{ asset('storage/' . $img->image) }}" alt="{{ $img->caption ?? $project->title }}">
                        @if($img->caption)
                            <div class="gallery-item-body">{{ $img->caption }}</div>
                        @endif
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-sm text-neutral-500">Belum ada gambar gallery.</p>
        @endif
    </div>
@endsection
