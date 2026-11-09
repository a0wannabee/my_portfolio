@extends('layouts.app')

@section('title', $project->title . ' - Portfolio')

@section('content')
    <div class="project-public">
        <h1 style="margin-top: 0;">{{ $project->title }}</h1>

        <p style="color: #6c757d; font-size: 14px;">
            Kategori: {{ $project->category?->name ?? '-' }}
            @if($project->technologies->isNotEmpty())
                &middot; Teknologi: {{ $project->technologies->pluck('name')->join(', ') }}
            @endif
        </p>

        @if($project->thumbnail)
            <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="{{ $project->title }}" class="thumb-lg">
        @endif

        <p>{{ $project->description }}</p>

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
            <p style="color: #6c757d;">Belum ada gambar gallery.</p>
        @endif
    </div>
@endsection
