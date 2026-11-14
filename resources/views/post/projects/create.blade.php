@extends('post.layouts.app')

@section('title', 'Tambah Project - Portfolio')

@section('content')
    <h1>Tambah Project Baru</h1>

    @if ($errors->any())
        <div class="alert-error">
            <ul class="error-list">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="form-container">
        <form action="{{ route('post.projects.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label for="title">Judul Project</label>
                <input type="text" name="title" id="title" required value="{{ old('title') }}">
            </div>

            <div class="form-group">
                <label for="category_id">Kategori</label>
                <select name="category_id" id="category_id" required style="width: 100%; padding: 10px 12px; border: 1px solid #ccc; border-radius: 4px;">
                    <option value="">-- Pilih kategori --</option>
                    @foreach($categories as $c)
                        <option value="{{ $c->id }}" @selected((string) old('category_id') === (string) $c->id)>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="short_description">Deskripsi Singkat (tampil di card)</label>
                <input type="text" name="short_description" id="short_description" maxlength="255" value="{{ old('short_description') }}">
            </div>

            <div class="form-group">
                <label for="description">Deskripsi</label>
                <textarea name="description" id="description" required>{{ old('description') }}</textarea>
            </div>

            <div class="form-group">
                <label for="status">Status</label>
                <select name="status" id="status" required style="width: 100%; padding: 10px 12px; border: 1px solid #ccc; border-radius: 4px;">
                    <option value="draft" @selected(old('status', 'draft') === 'draft')>Draft</option>
                    <option value="published" @selected(old('status') === 'published')>Published</option>
                </select>
            </div>

            <div class="form-group">
                <label for="project_date">Tanggal Project</label>
                <input type="date" name="project_date" id="project_date" value="{{ old('project_date') }}">
            </div>

            <div class="form-group">
                <label>Teknologi</label>
                <div style="display: flex; flex-wrap: wrap; gap: 12px;">
                    @foreach($technologies as $t)
                        <label style="font-weight: normal;">
                            <input type="checkbox" name="technologies[]" value="{{ $t->id }}" @checked(in_array($t->id, old('technologies', [])))>
                            {{ $t->name }}
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="form-group">
                <label style="font-weight: normal;">
                    <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured'))>
                    Jadikan project unggulan
                </label>
            </div>

            <div class="form-group">
                <label for="project_url">URL Project</label>
                <input type="url" name="project_url" id="project_url" placeholder="https://..." value="{{ old('project_url') }}">
            </div>

            <div class="form-group">
                <label for="repository_url">URL Repository</label>
                <input type="url" name="repository_url" id="repository_url" placeholder="https://github.com/..." value="{{ old('repository_url') }}">
            </div>

            <div class="form-group">
                <label for="thumbnail">Thumbnail (jpg/png/webp, min 400x300, maks 2 MB)</label>
                <input type="file" name="thumbnail" id="thumbnail" accept="image/*">
                @error('thumbnail')
                    <p style="color: #dc3545; font-size: 14px;">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">Simpan Data</button>
        </form>
    </div>
@endsection