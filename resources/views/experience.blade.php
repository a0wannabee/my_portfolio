@extends('layouts.app')

@section('title', 'Experience - Portfolio')

@section('content')
    <p class="label-mono mb-4">Experience</p>
    <h1>Pengalaman</h1>
    <ol class="list-card">
        @forelse ($experiences as $experience)
            <li class="grid gap-2 p-6 md:grid-cols-4">
                <p class="label-mono !mb-0">{{ $experience->period ?: '-' }}</p>
                <div class="md:col-span-3">
                    <h2 class="!mb-1 !mt-0 text-xl">{{ $experience->title }}</h2>
                    <p class="!mb-2 font-medium">{{ $experience->organization }}</p>
                    <p class="!mb-0 text-sm text-neutral-700">{{ $experience->description }}</p>
                </div>
            </li>
        @empty
            <li class="p-6">Belum ada data pengalaman.</li>
        @endforelse
    </ol>
@endsection
