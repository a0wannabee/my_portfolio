@extends('layouts.app')

@section('title', 'Pengaturan Akun - Portfolio')

@section('content')
    <p class="label-mono mb-2">Akun</p>
    <h1>Pengaturan Akun</h1>

    <div class="grid max-w-3xl gap-4">
        <div class="card p-6 sm:p-8 [&_h2]:!mt-0">
            @include('profile.partials.update-profile-information-form')
        </div>

        <div class="card p-6 sm:p-8 [&_h2]:!mt-0">
            @include('profile.partials.update-password-form')
        </div>

        <div class="card border-red-200 p-6 sm:p-8 [&_h2]:!mt-0">
            @include('profile.partials.delete-user-form')
        </div>
    </div>
@endsection
