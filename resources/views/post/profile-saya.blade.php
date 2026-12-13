@extends('post.layouts.app')

@section('title', 'Profil Saya')

@section('content')
    <p class="label-mono mb-2">Akun</p>
    <h1>Profil Saya</h1>

    <div class="grid max-w-4xl gap-4 md:grid-cols-[1fr_1.2fr]">
        <div class="card flex flex-col items-center p-8 text-center">
            @if (Auth::user()->avatar)
                <img src="{{ asset('storage/' . Auth::user()->avatar) }}" alt="Foto profil {{ Auth::user()->name }}"
                     class="mb-4 h-32 w-32 rounded-full object-cover ring-4 ring-brand-100">
            @else
                <div class="mb-4 flex h-32 w-32 items-center justify-center rounded-full bg-brand-50 text-4xl font-bold text-brand-600">
                    {{ Str::upper(Str::substr(Auth::user()->name, 0, 1)) }}
                </div>
            @endif
            <p class="!mb-1 text-xl font-semibold">{{ Auth::user()->name }}</p>
            <p class="!mb-3 text-sm text-neutral-500">{{ Auth::user()->email }}</p>
            <span class="rounded-full bg-mint-50 px-3 py-0.5 font-mono text-xs uppercase tracking-widest text-mint-700">{{ Auth::user()->role ?? '-' }}</span>
            <p class="!mb-0 mt-4 text-xs text-neutral-500">Terdaftar sejak {{ Auth::user()->created_at->format('d M Y') }}</p>
            <a href="{{ route('profile.edit') }}" class="btn btn-secondary mt-6">Pengaturan akun</a>
        </div>

        <div class="card p-6 sm:p-8">
            <h2 class="!mt-0 text-lg">Ganti Foto Profil</h2>
            <form action="{{ route('post.profile.avatar') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PATCH')
                <div class="form-group">
                    <label for="avatar">Foto Profil (jpg/png/webp, min 200x200, maks 2 MB)</label>
                    <input type="file" name="avatar" id="avatar" accept="image/*"
                           class="block w-full rounded-xl border border-dashed border-neutral-300 p-3 text-sm file:mr-3 file:rounded-full file:border-0 file:bg-brand-50 file:px-4 file:py-1.5 file:text-brand-700">
                    @error('avatar')
                        <p class="!mb-0 mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <button type="submit" class="btn btn-primary">Upload Foto</button>
            </form>
        </div>
    </div>
@endsection
