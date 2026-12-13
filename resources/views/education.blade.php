@extends('layouts.app')

@section('title', 'Education - Portfolio')

@section('content')
    <p class="label-mono mb-4">Education</p>
    <h1>Pendidikan</h1>
    <ol class="list-card">
        @forelse ($educations as $education)
            <li class="grid gap-2 p-6 md:grid-cols-4">
                <p class="label-mono !mb-0">{{ $education->period ?: '-' }}</p>
                <div class="md:col-span-3">
                    <h2 class="!mb-1 !mt-0 text-xl">{{ $education->institution }}</h2>
                    <p class="!mb-2 font-medium">{{ $education->program }}</p>
                    <p class="!mb-0 text-sm text-neutral-700">{{ $education->description }}</p>
                </div>
            </li>
        @empty
            <li class="p-6">Belum ada data pendidikan.</li>
        @endforelse
    </ol>
@endsection
