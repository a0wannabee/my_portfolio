@extends('layouts.app')

@section('title', 'Kontak - Portfolio')

@section('content')
    <h1>Hubungi Saya</h1>

    {{-- pesan sukses sudah ditampilkan di layouts/app.blade.php --}}

    <div class="form-container">
        <form action="{{ route('contact.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="name">Nama</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}">
                @error('name') <p style="color:#e3342f; font-size:13px;">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}">
                @error('email') <p style="color:#e3342f; font-size:13px;">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="subject">Subjek</label>
                <input type="text" name="subject" id="subject" value="{{ old('subject') }}">
                @error('subject') <p style="color:#e3342f; font-size:13px;">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="message">Pesan</label>
                <textarea name="message" id="message" rows="5">{{ old('message') }}</textarea>
                @error('message') <p style="color:#e3342f; font-size:13px;">{{ $message }}</p> @enderror
            </div>

            <button type="submit" class="btn btn-primary">Kirim Pesan</button>
        </form>
    </div>
@endsection