@extends('layouts.app')

@section('title', 'Kontak - Portfolio')

@section('content')
    <p class="label-mono mb-4">Contact</p>
    <h1>Hubungi Saya</h1>
    <p class="text-neutral-600">Kirim pesan lewat form di bawah, atau langsung lewat:</p>
    <x-social-links class="mb-8" />

    {{-- pesan sukses sudah ditampilkan di layouts/app.blade.php --}}

    <div class="form-container">
        <form action="{{ route('contact.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="name">Nama</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}">
                @error('name') <p class="!mb-0 mt-1 text-xs font-medium underline">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}">
                @error('email') <p class="!mb-0 mt-1 text-xs font-medium underline">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="subject">Subjek</label>
                <input type="text" name="subject" id="subject" value="{{ old('subject') }}">
                @error('subject') <p class="!mb-0 mt-1 text-xs font-medium underline">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="message">Pesan</label>
                <textarea name="message" id="message" rows="5">{{ old('message') }}</textarea>
                @error('message') <p class="!mb-0 mt-1 text-xs font-medium underline">{{ $message }}</p> @enderror
            </div>

            <button type="submit" class="btn btn-primary">Kirim Pesan</button>
        </form>
    </div>
@endsection