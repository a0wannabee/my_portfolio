@extends('layouts.app')

@section('title', '404 - Halaman tidak ditemukan')

@section('content')
    <section class="flex flex-col items-center py-16 text-center">
        <p class="label-mono mb-6">Error 404</p>
        <x-select-frame color="pink" class="mb-8 inline-block px-6 py-4">
            <p class="!mb-0 text-7xl font-bold md:text-8xl">404</p>
        </x-select-frame>
        <h1 class="!mb-3 !text-3xl">Halaman tidak ditemukan</h1>
        <p class="max-w-md text-neutral-600">Alamat yang kamu buka tidak ada, atau project-nya sudah dipindah.</p>
        <div class="mt-6 flex flex-wrap justify-center gap-2">
            <a href="{{ route('home') }}" class="btn btn-primary">Kembali ke Home</a>
            <a href="{{ route('portfolio.index') }}" class="btn btn-secondary">Lihat Project</a>
        </div>
    </section>
@endsection
