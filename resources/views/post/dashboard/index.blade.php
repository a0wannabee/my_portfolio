@extends('post.layouts.app')

@section('title', 'Dashboard - Portfolio')

@section('content')
    <h1>Dashboard</h1>

    <div class="stat-grid">
        <x-stat-card label="Projects" :value="$totalProjects" />
        <x-stat-card label="Categories" :value="$totalCategories" />
        <x-stat-card label="Technologies" :value="$totalTechnologies"/>
        <x-stat-card label="Skills" :value="$totalSkills"/>
        <x-stat-card label="Published" :value="$publishedProjects" />
        <x-stat-card label="Draft" :value="$draftProjects" />
        <x-stat-card label="Messages" :value="$totalMessages" color="#9561e2" />
        <x-stat-card label="Belum Dibaca" :value="$unreadMessages" color="#e3342f" />
        <x-stat-card label="Job Pending" :value="$pendingJobs" color="#f6993f" />
        <x-stat-card label="Job Gagal" :value="$failedJobs" color="#e3342f" />
    </div>

    <h2>Status Cache</h2>
    <table>
        <thead>
            <tr>
                <th>Key</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($cacheStatus as $key => $ada)
                <tr>
                    <td>{{ $key }}</td>
                    <td>{{ $ada ? 'Tersimpan' : 'Kosong' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <form action="{{ route('post.cache.clear') }}" method="POST" style="margin-top: 10px;">
        @csrf
        <button type="submit">Bersihkan Cache</button>
    </form>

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
                    <td>{{ $category->projects_count }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
