@extends('layouts.app')

@section('title', 'About - Portfolio')

@section('content')
    <p class="label-mono mb-4">About</p>
    <h1>Tentang Saya</h1>

    <div class="cell-grid md:grid-cols-3">
        <div class="cell p-6 md:col-span-2">
            <p class="text-lg">Saya mahasiswa Teknologi Rekayasa Perangkat Lunak (Applied Software Engineering) di Universitas Gadjah Mada yang merancang antarmuka dan membangunnya dari ujung ke ujung.</p>
            <p>Pengalaman saya mencakup desain UI/UX untuk web dan antarmuka game, serta pengembangan web full-stack. Saya analitis, senang berkolaborasi, cepat belajar, dan tertarik pada cara perusahaan teknologi besar membangun produk dalam skala besar.</p>
        </div>
        <div class="cell p-6">
            <p class="label-mono mb-3">Bidang</p>
            <ul class="space-y-1 text-sm">
                <li>UI/UX Design</li>
                <li>Game UI Design</li>
                <li>Full-Stack Web Development</li>
                <li>Graphic Design</li>
            </ul>
        </div>
    </div>

    <h2>Organisasi</h2>
    <div class="cell-grid md:grid-cols-2">
        <div class="cell p-6">
            <h3 class="font-semibold">Human Resources, ASSETS</h3>
            <p class="mb-0 mt-1 text-sm text-neutral-700">Mengelola pengembangan internal dan sumber daya mahasiswa di Program Studi Teknologi Rekayasa Perangkat Lunak.</p>
        </div>
        <div class="cell p-6">
            <h3 class="font-semibold">Anggota, UXGAMA KOMATIK</h3>
            <p class="mb-0 mt-1 text-sm text-neutral-700">Aktif di komunitas UI/UX untuk meningkatkan standar visual dan pengalaman pengguna aplikasi.</p>
        </div>
    </div>

    <h2>Prestasi</h2>
    <ul class="list-card">
        <li class="p-4 text-sm">Juara 4 (Honorable Mention), Kuis Kebumian OLKENAS UMS tingkat nasional</li>
        <li class="p-4 text-sm">Lolos babak kualifikasi Olimpiade Sains Nasional (OSN) Kebumian</li>
    </ul>
@endsection
