@extends('post.layouts.app')

@section('title', $project->title . ' - Portfolio')

@section('content')
<div class="form-container">
    <h1 style="margin-top: 0; margin-bottom: 10px;">{{ $project->title }}</h1>
    <p style="color: #6c757d; font-size: 0.9rem; margin-bottom: 20px;">
        Tanggal Dibuat: {{ $project->created_at }}
        &middot; Kategori: {{ $project->category?->name ?? '-' }}
        @if($project->technologies->isNotEmpty())
            &middot; Teknologi: {{ $project->technologies->pluck('name')->join(', ') }}
        @endif
    </p>

    @if($project->thumbnail)
        <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="{{ $project->title }}" class="thumb-lg">
    @endif

    <div style="margin-bottom: 30px; line-height: 1.6; font-size: 1.05rem;">
        {{ $project->description }}
    </div>

    <h2>Gallery</h2>

    @error('images')
        <p style="color: #dc3545; font-size: 14px;">{{ $message }}</p>
    @enderror
    @error('images.*')
        <p style="color: #dc3545; font-size: 14px;">{{ $message }}</p>
    @enderror

    <form action="{{ route('post.projects.images.store', $project) }}" method="POST" enctype="multipart/form-data" style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
        @csrf
        <input type="file" name="images[]" multiple accept="image/*">
        <button type="submit" class="btn btn-primary">Upload Gallery</button>
    </form>

    @if($project->images->isNotEmpty())
        <div class="gallery-grid">
            @foreach($project->images as $img)
                <div class="gallery-item">
                    <img src="{{ asset('storage/' . $img->image) }}" alt="{{ $img->caption ?? $project->title }}">
                    <div class="gallery-item-body">
                        <form action="{{ route('post.projects.images.update', [$project, $img]) }}" method="POST" style="display: flex; gap: 6px; margin-bottom: 6px;">
                            @csrf
                            @method('PUT')
                            <input type="text" name="caption" value="{{ $img->caption }}" placeholder="Caption" maxlength="255" style="flex: 1; min-width: 0; padding: 4px 6px; border: 1px solid #ccc; border-radius: 4px; font-size: 13px;">
                            <button type="submit" class="btn btn-primary" style="padding: 4px 10px; font-size: 13px;">Simpan</button>
                        </form>
                        <form action="{{ route('post.projects.images.destroy', [$project, $img]) }}" method="POST" onsubmit="return confirm('Hapus gambar ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn" style="background-color: #dc3545; color: white; border: none; cursor: pointer; padding: 4px 10px; font-size: 13px;">Hapus</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <p style="color: #6c757d; margin: 15px 0;">Belum ada gambar gallery.</p>
    @endif

    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; border-top: 1px solid #eee; padding-top: 20px;">
        <!-- Kelompok Tombol Aksi (Edit & Delete) -->
        <div style="display: flex; gap: 10px; align-items: center;">
            <a href="{{ route('post.projects.edit', $project->id) }}" class="btn" style="background-color: #28a745; color: white; text-decoration: none; padding: 8px 16px; border-radius: 4px; font-weight: 500;">Edit</a>
            
            <button type="button" onclick="confirmDelete()" class="btn" style="background-color: #dc3545; color: white; border: none; cursor: pointer; padding: 8px 16px; border-radius: 4px; font-weight: 500;">Hapus</button>
        </div>

        <!-- Tombol Kembali -->
        <div>
            <a href="{{ route('post.projects.index') }}" class="btn" style="background-color: #6c757d; color: white; text-decoration: none; padding: 8px 16px; border-radius: 4px; font-weight: 500;">Kembali</a>
        </div>
    </div>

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