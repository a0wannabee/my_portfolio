@extends('post.layouts.app')

@section('title', 'Daftar Project - Portfolio')

@section('content')
    <h1>Daftar Project</h1>

    <!-- Ringkasan data (Retrieving Aggregates) -->
    <p class="text-sm text-neutral-600">
        Total: <strong>{{ $totalProjects }}</strong> project
        &middot; Published: <strong>{{ $publishedProjects }}</strong>
        &middot; Di trash: <strong>{{ $trashedProjects }}</strong>
        @if($latestProject)
            &middot; Terbaru: <strong>{{ $latestProject->title }}</strong>
        @endif
    </p>

    <div style="display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 20px;">
        <a href="{{ route('post.projects.create') }}" class="btn btn-primary">Tambah Project Baru</a>
        <a href="{{ route('post.projects.trash') }}" class="btn btn-secondary">Trash</a>
    </div>

    <!-- Pencarian & filter status (Local Scope) -->
    <form action="{{ route('post.projects.index') }}" method="GET" style="display: flex; gap: 10px; flex-wrap: wrap;">
        <input type="text" name="search" placeholder="Cari judul atau deskripsi..." value="{{ request('search') }}">
        <select name="status" onchange="this.form.submit()">
            <option value="">Semua Status</option>
            <option value="published" @selected(request('status') === 'published')>Published</option>
            <option value="draft" @selected(request('status') === 'draft')>Draft</option>
        </select>
        <select name="per_page" onchange="this.form.submit()">
            @foreach([5, 10, 25] as $jumlah)
                <option value="{{ $jumlah }}" @selected($perPage === $jumlah)>{{ $jumlah }} per halaman</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-primary">Cari</button>
        @if(request()->hasAny(['search', 'status', 'per_page']))
            <a href="{{ route('post.projects.index') }}" class="btn btn-secondary">Reset</a>
        @endif
    </form>

    <p class="result-count" style="margin-top: 12px;">{{ $projects->total() }} hasil ditemukan</p>

    <table>
        <thead>
            <tr>
                <th style="width: 6%;">No</th>
                <th style="width: 24%;">Judul Project</th>
                <th style="width: 15%;">Kategori</th>
                <th style="width: 20%;">Deskripsi</th>
                <th style="width: 10%;">Status</th>
                <th style="width: 15%;">Tanggal</th>
                <th style="width: 10%;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($projects as $index => $project)
                <tr>
                    <td>{{ $projects->firstItem() + $index }}</td>
                    <td>{{ $project->title }}</td>
                    <td>{{ $project->category?->name ?? '-' }}</td>
                    <td>{{ Str::limit($project->short_description ?? $project->description, 50) }}</td>
                    <td>{{ ucfirst($project->status) }}</td>
                    <td>{{ $project->created_at?->format('d M Y') }}</td>
                    <td>
                        <a href="{{ route('post.projects.show', $project->id) }}" class="btn btn-detail">Detail</a>
                        <a href="{{ route('post.projects.edit', $project->id) }}" class="btn btn-detail">Edit</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center text-neutral-500">Tidak ada project yang cocok.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Informasi halaman + tautan halaman -->
    <div class="pagination-wrapper">
        <p class="pagination-info">
            Halaman : {{ $projects->currentPage() }}
            &middot; Jumlah Data : {{ $projects->total() }}
            &middot; Data Per Halaman : {{ $projects->perPage() }}
        </p>

        {{ $projects->links('vendor.pagination.portfolio') }}
    </div>
@endsection