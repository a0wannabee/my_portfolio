@extends('post.layouts.app')

@section('title', 'Pesan Masuk - Portfolio')

@section('content')
    <h1>Pesan Masuk</h1>

    <table>
        <thead>
            <tr>
                <th>Nama</th>
                <th>Email</th>
                <th>Subjek</th>
                <th>Dikirim</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($contacts as $contact)
                <tr>
                    <td>{{ $contact->name }}</td>
                    <td>{{ $contact->email }}</td>
                    <td>{{ $contact->subject ?? '-' }}</td>
                    <td>{{ $contact->created_at->format('d M Y H:i') }}</td>
                    <td>
                        @if($contact->is_read)
                            <span class="tech-badge">Sudah dibaca</span>
                        @else
                            <span class="tech-badge !bg-brand-500 !text-white">Belum dibaca</span>
                        @endif
                    </td>
                    <td><a href="{{ route('post.contacts.show', $contact) }}" class="btn-detail">Buka</a></td>
                </tr>
            @empty
                <tr><td colspan="6">Belum ada pesan.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $contacts->links('vendor.pagination.portfolio') }}
@endsection
