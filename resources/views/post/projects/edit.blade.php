@extends('post.layouts.app')

@section('title', 'Edit Project - Portfolio')

@section('content')
<h1>Edit Project</h1>

@if ($errors->any())
<div>
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="form-container">
    <form action="{{ route('post.projects.update', $project->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="title">Judul Project</label>
            <input type="text" name="title" id="title" required value="{{ old('title', $project->title) }}">
        </div>

        <div class="form-group">
            <label for="category_id">Kategori</label>
            <select name="category_id" id="category_id" required style="width: 100%; padding: 10px 12px; border: 1px solid #ccc; border-radius: 4px;">
                <option value="">-- Pilih kategori --</option>
                @foreach($categories as $c)
                    <option value="{{ $c->id }}" @selected((string) old('category_id', $project->category_id) === (string) $c->id)>{{ $c->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="short_description">Deskripsi Singkat (tampil di card)</label>
            <input type="text" name="short_description" id="short_description" maxlength="255" value="{{ old('short_description', $project->short_description) }}">
        </div>

        <div class="form-group">
            <label for="description">Deskripsi</label>
            <textarea name="description" id="description" required>{{ old('description', $project->description) }}</textarea>
        </div>

        <div class="form-group">
            <label for="status">Status</label>
            <select name="status" id="status" required style="width: 100%; padding: 10px 12px; border: 1px solid #ccc; border-radius: 4px;">
                <option value="draft" @selected(old('status', $project->status) === 'draft')>Draft</option>
                <option value="published" @selected(old('status', $project->status) === 'published')>Published</option>
            </select>
        </div>

        <div class="form-group">
            <label for="project_date">Tanggal Project</label>
            <input type="date" name="project_date" id="project_date" value="{{ old('project_date', $project->project_date?->format('Y-m-d')) }}">
        </div>

        <div class="form-group">
            <label>Teknologi</label>
            <div style="display: flex; flex-wrap: wrap; gap: 12px;">
                @foreach($technologies as $t)
                    <label style="font-weight: normal;">
                        <input type="checkbox" name="technologies[]" value="{{ $t->id }}" @checked(in_array($t->id, old('technologies', $project->technologies->pluck('id')->all())))>
                        {{ $t->name }}
                    </label>
                @endforeach
            </div>
        </div>

        <div class="form-group">
            <label style="font-weight: normal;">
                <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $project->is_featured))>
                Jadikan project unggulan
            </label>
        </div>

        <div class="form-group">
            <label for="project_url">URL Project</label>
            <input type="url" name="project_url" id="project_url" placeholder="https://..." value="{{ old('project_url', $project->project_url) }}">
        </div>

        <div class="form-group">
            <label for="repository_url">URL Repository</label>
            <input type="url" name="repository_url" id="repository_url" placeholder="https://github.com/..." value="{{ old('repository_url', $project->repository_url) }}">
        </div>

        <div class="form-group">
            <label for="thumbnail">Thumbnail (kosongkan kalau tidak diganti)</label>
            @if($project->thumbnail)
                <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="{{ $project->title }}" style="display: block; max-width: 240px; border-radius: 4px; margin-bottom: 8px;">
            @endif
            <input type="file" name="thumbnail" id="thumbnail" accept="image/*">
            @error('thumbnail')
                <p style="color: #dc3545; font-size: 14px;">{{ $message }}</p>
            @enderror
        </div>

        <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="{{ route('post.projects.index') }}" class="btn" style="background-color: #6c757d; color: white; text-decoration: none; padding: 6px 12px; border-radius: 4px;">Batal</a>
            
            <!-- Form Delete yang disatukan layoutnya -->
            <button type="button" onclick="confirmDelete()" class="btn" style="background-color: #dc3545; color: white; border: none; cursor: pointer; padding: 6px 12px; border-radius: 4px;">Hapus</button>
        </div>
    </form>

    <!-- Form Delete Tersembunyi untuk eksekusi SweetAlert -->
    <form id="delete-form" action="{{ route('post.projects.destroy', $project->id) }}" method="POST" style="display: none;">
        @csrf
        @method('DELETE')
    </form>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function confirmDelete() {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Data project ini akan dipindahkan ke trash.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form').submit();
                }
            });
        }
    </script>
</div>
@endsection