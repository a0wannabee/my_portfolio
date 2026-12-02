@extends('layouts.app')

@section('title', 'Experience - Portfolio')

@section('content')
    <h1>Pengalaman</h1>
    @forelse ($experiences as $experience)
        <h2>{{ $experience->title }}</h2>
        <p><strong>{{ $experience->organization }}</strong>@if ($experience->period) ({{ $experience->period }})@endif</p>
        <p>{{ $experience->description }}</p>
    @empty
        <p>Belum ada data pengalaman.</p>
    @endforelse
@endsection
