@extends('post.layouts.app')

@section('title', 'Dashboard - Portfolio')

@section('content')
    <h1>Dashboard</h1>

    {{-- Kartu statistik pakai komponen x-stat-card --}}
    <div class="stat-grid">
        <x-stat-card label="Projects" :value="$totalProjects" />
        <x-stat-card label="Categories" :value="$totalCategories" />
        <x-stat-card label="Technologies" :value="$totalTechnologies"/>
        <x-stat-card label="Skills" :value="$totalSkills"/>
        <x-stat-card label="Published" :value="$publishedProjects" />
        <x-stat-card label="Draft" :value="$draftProjects" />
    </div>

    <h2>Skill Teratas</h2>
    <ul>
        @foreach($topSkills as $skill)
            <li>{{ $skill->name }}: {{ $skill->level }}%</li>
        @endforeach
    </ul>

    <h2>Project per Kategori</h2>
    <table>
        <thead>
            <tr>
                <th>Kategori</th>
                <th>Jumlah Project</th>
            </tr>
        </thead>
        <tbody>
            @foreach($categories as $category)
                <tr>
                    <td>{{ $category->name }}</td>
                    {{-- projects_count dibuat otomatis oleh withCount() --}}
                    <td>{{ $category->projects_count }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
