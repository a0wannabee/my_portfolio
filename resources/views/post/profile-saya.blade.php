@extends('post.layouts.app')

@section('title', 'Profil Saya')

@section('content')
<div style="max-width: 900px; margin: 40px auto; padding: 0 20px;">
    <h1>Profil Saya</h1>

    @if(Auth::user()->avatar)
        <img src="{{ asset('storage/' . Auth::user()->avatar) }}" alt="Foto profil {{ Auth::user()->name }}" style="width: 120px; height: 120px; object-fit: cover; border-radius: 50%; margin-bottom: 15px;">
    @endif

    <p><strong>Nama:</strong> {{ Auth::user()->name }}</p>
    <p><strong>Email:</strong> {{ Auth::user()->email }}</p>
    <p><strong>Role:</strong> {{ Auth::user()->role ?? '-' }}</p>
    <p><strong>Terdaftar sejak:</strong> {{ Auth::user()->created_at->format('d M Y') }}</p>

    {{-- Upload foto profil: enctype wajib agar file ikut terkirim --}}
    <div class="form-container">
        <form action="{{ route('post.profile.avatar') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PATCH')
            <div class="form-group">
                <label for="avatar">Foto Profil (jpg/png/webp, min 200x200, maks 2 MB)</label>
                <input type="file" name="avatar" id="avatar" accept="image/*">
                @error('avatar')
                    <p style="color: #dc3545; font-size: 14px;">{{ $message }}</p>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary">Upload Foto</button>
        </form>
    </div>
</div>
@endsection
