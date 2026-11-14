<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Project;
use App\Models\Technology;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

// Data uji P11: 12 project published dengan kategori, teknologi, dan tanggal.
// Tidak menghapus data lama. Jalankan: php artisan db:seed --class=P11ProjectSeeder
class P11ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([CategorySeeder::class, TechnologySeeder::class]);

        $data = [
            ['Laravel Blog', 'Web App', ['Laravel', 'MySQL'], '2026-10-12', 'Blog pribadi dengan editor artikel dan komentar'],
            ['Toko Online Kopi', 'Web App', ['Laravel', 'JavaScript', 'MySQL'], '2026-08-03', 'Toko online biji kopi dengan keranjang belanja'],
            ['Kasir Warung Flutter', 'Mobile App', ['Flutter', 'SQLite'], '2026-06-21', 'Aplikasi kasir offline untuk warung kecil'],
            ['Dashboard Penjualan', 'Data & Dashboard', ['Laravel', 'JavaScript'], '2026-09-15', 'Grafik penjualan harian dan bulanan'],
            ['Sistem Absensi Siswa', 'Web App', ['PHP', 'MySQL', 'Bootstrap'], '2025-11-30', 'Absensi siswa dengan rekap per kelas'],
            ['Desain Aplikasi Perpustakaan', 'UI/UX Design', ['Tailwind CSS'], '2026-02-14', 'Prototipe UI aplikasi peminjaman buku'],
            ['Booking Lapangan Futsal', 'Web App', ['Laravel', 'Tailwind CSS'], '2026-04-09', 'Reservasi lapangan dengan jadwal real time'],
            ['Catatan Keuangan Mobile', 'Mobile App', ['Flutter'], '2025-12-25', 'Pencatat pemasukan dan pengeluaran pribadi'],
            ['Inventaris Gudang Desktop', 'Desktop App', ['PHP', 'SQLite'], '2025-09-01', 'Aplikasi stok barang untuk gudang kecil'],
            ['Portal Profil Desa', 'Web App', ['Laravel', 'Bootstrap'], '2026-07-17', 'Website profil dan berita desa'],
            ['Monitoring Suhu Ruangan', 'Data & Dashboard', ['JavaScript', 'MySQL'], null, 'Dashboard suhu dan kelembapan dari sensor'],
            ['Landing Page Kafe', 'UI/UX Design', ['JavaScript', 'Tailwind CSS'], '2026-03-05', 'Halaman promosi menu kafe'],
        ];

        foreach ($data as [$title, $category, $techs, $date, $short]) {
            $project = Project::updateOrCreate(['title' => $title], [
                'slug' => Str::slug($title),
                'short_description' => $short,
                'description' => $short . '. Project ini dibuat sebagai contoh data uji pertemuan 11.',
                'status' => 'published',
                'category_id' => Category::where('name', $category)->value('id'),
                'project_date' => $date,
                'repository_url' => 'https://github.com/a0wannabee/my_portfolio',
            ]);

            $project->technologies()->sync(Technology::whereIn('name', $techs)->pluck('id'));
        }
    }
}
