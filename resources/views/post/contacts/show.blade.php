@extends('post.layouts.app')

@section('title', 'Detail Pesan - Portfolio')

@section('content')
    <h1>{{ $contact->subject ?? '(Tanpa subjek)' }}</h1>
    <p><strong>Dari:</strong> {{ $contact->name }} &lt;{{ $contact->email }}&gt;</p>
    <p><strong>Dikirim:</strong> {{ $contact->created_at->format('d M Y H:i') }}</p>
    <div style="white-space: pre-line; margin: 20px 0;">{{ $contact->message }}</div>
    <a href="{{ route('post.contacts.index') }}" class="btn btn-secondary">Kembali</a>
@endsection
