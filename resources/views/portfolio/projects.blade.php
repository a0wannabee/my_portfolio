@extends('layouts.app')

@section('title', 'Projects - Portfolio')

@section('content')
    <h1>Projects</h1>

    @forelse($projects as $project)
        <div class="project-public">
            <h2 style="margin-top: 0;">{{ $project->title }}</h2>

            @if($project->thumbnail)
                <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="{{ $project->title }}" class="thumb-lg">
            @endif

            <p>{{ $project->description }}</p>

            @if($project->images->isNotEmpty())
                <div class="gallery-grid">
                    @foreach($project->images as $img)
                        <div class="gallery-item">
                            <img src="{{ asset('storage/' . $img->image) }}" alt="{{ $img->caption ?? $project->title }}">
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    @empty
        <p>Belum ada project yang dipublikasikan.</p>
    @endforelse

    {{ $projects->links('vendor.pagination.portfolio') }}
@endsection
