@extends('layouts.app')

@section('title', 'Education - Portfolio')

@section('content')
    <h1>Pendidikan</h1>
    @forelse ($educations as $education)
        <h2>{{ $education->institution }}</h2>
        <p><strong>{{ $education->program }}</strong>@if ($education->period) ({{ $education->period }})@endif</p>
        <p>{{ $education->description }}</p>
    @empty
        <p>Belum ada data pendidikan.</p>
    @endforelse
@endsection
