@extends('post.layouts.app')

@section('title', 'Trash Project - Portfolio')

@section('content')
    <h1>Trash Project</h1>

    <a href="{{ route('post.projects.index') }}" class="btn btn-secondary">Kembali ke Daftar</a>

    <table>
        <thead>
            <tr>
                <th style="width: 6%;">No</th>
                <th style="width: 25%;">Judul Project</th>
                <th style="width: 34%;">Deskripsi</th>
                <th style="width: 15%;">Dihapus Pada</th>
                <th style="width: 20%;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($projects as $index => $project)
                <tr>
                    <td>{{ $projects->firstItem() + $index }}</td>
                    <td>{{ $project->title }}</td>
                    <td>{{ $project->description }}</td>
                    <td>{{ $project->deleted_at }}</td>
                    <td>
                        <div style="display: flex; gap: 6px; flex-wrap: wrap;">
                            <form action="{{ route('post.projects.restore', $project->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-success" style="padding: 6px 12px; font-size: 13px;">Restore</button>
                            </form>

                            <form action="{{ route('post.projects.force-delete', $project->id) }}" method="POST" class="force-delete-form">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-secondary">Hapus Permanen</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center text-neutral-500">Trash kosong.</td>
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

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.querySelectorAll('.force-delete-form').forEach((form) => {
            form.addEventListener('submit', (event) => {
                event.preventDefault();
                Swal.fire({
                    title: 'Hapus permanen?',
                    text: "Data project ini tidak bisa dikembalikan lagi!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#ef4444',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: 'Ya, Hapus Permanen!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    </script>
@endsection