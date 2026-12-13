<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>500 - Terjadi kesalahan</title>
    @vite(['resources/css/app.css'])
</head>
<body class="flex min-h-screen items-center justify-center p-6">
    <section class="flex flex-col items-center text-center">
        <p class="label-mono mb-6">Error 500</p>
        <x-select-frame color="amber" class="mb-8 inline-block px-6 py-4">
            <p class="!mb-0 text-7xl font-bold md:text-8xl">500</p>
        </x-select-frame>
        <h1 class="!mb-3 !text-3xl">Ada yang error di server</h1>
        <p class="max-w-md text-neutral-600">Coba muat ulang halaman ini beberapa saat lagi.</p>
        <a href="{{ url('/') }}" class="btn btn-primary mt-6">Kembali ke Home</a>
    </section>
</body>
</html>
