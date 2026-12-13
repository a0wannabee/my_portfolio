<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Project;
use App\Models\Technology;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

// Data project portfolio: 7 project utama + 14 latihan praktikum/tugas kuliah (seadanya).
// Tidak menghapus data lama (updateOrCreate), aman dijalankan berulang.
// Jalankan: php artisan db:seed --class=CvPortfolioSeeder
class CvPortfolioSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([CategorySeeder::class, TechnologySeeder::class]);

        // [judul, kategori, teknologi, tanggal, ringkas, deskripsi, unggulan, status]
        $data = [
            ['SimakIn', 'UI/UX Design', ['Figma'], '2026-10-08',
                'Desain UI/UX web dan mobile untuk sistem monitoring PKL siswa SMK.',
                'Merancang UI/UX SimakIn (Sistem Informasi Manajemen Aktivitas & Kegiatan Industri), sistem monitoring PKL untuk SMK Negeri 1 Magelang, di Figma. Desainnya mencakup dashboard web dan aplikasi mobile. Dashboard web dipakai admin dan guru pembimbing untuk verifikasi pengajuan, memantau presensi dan jurnal harian, serta memberi penilaian. Aplikasi mobile dipakai siswa untuk presensi, mengisi jurnal, penilaian bulanan, dan chat dengan guru pembimbing.',
                true, 'published'],
            ['Bioloop AX', 'UI/UX Design', ['Figma'], '2026-05-10',
                'Desain UI/UX website pemetaan rantai pasok minyak jelantah di Yogyakarta.',
                'Merancang UI/UX sebuah website yang memetakan rantai pasok minyak jelantah (used cooking oil) di Yogyakarta.',
                true, 'published'],
            ['MabarStation', 'Web App', ['Laravel', 'PHP', 'MySQL', 'Tailwind CSS'], '2026-03-20',
                'Website full-stack untuk bisnis rental PlayStation.',
                'Merancang dan membangun website full-stack untuk bisnis rental PlayStation, mencakup front end dan back end.',
                true, 'published'],
            ['Mounthailand', 'Web App', ['Laravel', 'PHP', 'MySQL'], '2026-01-15',
                'Website full-stack untuk brand produk kopi.',
                'Membangun website full-stack untuk brand produk kopi, dari antarmuka sampai sisi server.',
                true, 'published'],
            ['Fakultas Sihir UGM', 'Game UI', ['Figma'], '2025-12-18',
                'Desain layar antarmuka game untuk proyek akhir semester.',
                'Merancang layar antarmuka game sebagai UI designer pada proyek akhir mata kuliah pengembangan game.',
                true, 'published'],
            ['Urban Farming: Soybean Microgreens', 'IoT & Riset', [], '2025-10-05',
                'Budidaya kedelai dengan metode microgreen untuk keberlanjutan.',
                'Proyek budidaya kedelai dengan metode microgreen sebagai bentuk pertanian perkotaan yang berkelanjutan.',
                false, 'published'],
            ['Arduino Security Safe', 'IoT & Riset', ['Arduino'], '2025-11-12',
                'Sistem brankas pengaman dengan Arduino, sensor, dan mikrokontroler.',
                'Sistem brankas pengaman yang dibangun dengan Arduino, sensor, dan mikrokontroler.',
                false, 'published'],
        ];

        $latihan = [
            ['Latihan Routing, View, dan Blade', ['Laravel', 'Blade'], 'P4'],
            ['Latihan Controller dan Model', ['Laravel', 'PHP'], 'P5'],
            ['Latihan CRUD Project', ['Laravel', 'MySQL'], 'P6'],
            ['Latihan Eloquent ORM', ['Laravel', 'MySQL'], 'P7'],
            ['Latihan Seeder dan Pagination', ['Laravel', 'SQLite'], 'P8'],
            ['Latihan Authentication dan Middleware', ['Laravel', 'PHP'], 'P9'],
            ['Latihan Dashboard dan File Upload', ['Laravel', 'Tailwind CSS'], 'P10'],
            ['Latihan Search, Filter, dan Sorting', ['Laravel', 'MySQL'], 'P11'],
            ['Latihan REST API dan Rate Limiting', ['Laravel', 'PHP'], 'P12'],
            ['Latihan Cache dan Queue', ['Laravel', 'MySQL'], 'P13'],
            ['Latihan Testing dan Deployment', ['Laravel', 'Docker'], 'P14'],
            ['Halaman Statis HTML dan CSS', ['JavaScript'], 'Tugas kuliah'],
        ];
        foreach ($latihan as $i => [$title, $techs, $tag]) {
            $data[] = [$title, 'Praktikum', $techs, sprintf('2026-%02d-10', min(12, $i + 1)),
                "Latihan praktikum Pemrograman Web Lanjut ($tag).",
                "Latihan praktikum Pemrograman Web Lanjut ($tag) yang dikerjakan di repository portfolio ini.",
                false, 'published'];
        }
        $data[] = ['Form Kontak Sederhana', 'Praktikum', ['PHP'], null,
            'Draft latihan form kontak.', 'Draft latihan form kontak sederhana, belum dipublikasikan.', false, 'draft'];
        $data[] = ['Latihan Git dan GitHub', 'Praktikum', [], null,
            'Draft latihan Git dan GitHub.', 'Draft latihan Git dan GitHub, belum dipublikasikan.', false, 'draft'];

        foreach ($data as $n => [$title, $category, $techs, $date, $short, $desc, $featured, $status]) {
            $slug = Str::slug($title);
            $image = database_path("seeders/images/{$slug}.jpg");
            if (is_file($image)) {
                $thumb = "projects/thumbnails/seed-{$slug}.jpg";
                Storage::disk('public')->put($thumb, file_get_contents($image));
            } else {
                $thumb = "projects/thumbnails/seed-{$slug}.svg";
                Storage::disk('public')->put($thumb, $this->thumbnail($title, $n + 1));
            }

            $project = Project::updateOrCreate(['title' => $title], [
                'slug' => $slug,
                'short_description' => $short,
                'description' => $desc,
                'status' => $status,
                'category_id' => Category::where('name', $category)->value('id'),
                'thumbnail' => $thumb,
                'project_date' => $date,
                'is_featured' => $featured,
            ]);
            $project->technologies()->sync(Technology::whereIn('name', $techs)->pluck('id'));
            $this->gallery($project);
        }
    }

    private array $captions = [
        'fakultas-sihir-ugm-1.jpg' => 'Layar judul game',
        'fakultas-sihir-ugm-2.jpg' => 'Layar input nama pemain',
        'simakin-1.jpg' => 'Dashboard guru pembimbing dan beranda aplikasi siswa',
        'simakin-2.jpg' => 'Halaman login web dan mobile',
        'simakin-3.jpg' => 'Dashboard administrator',
        'simakin-4.jpg' => 'Chat bimbingan di web guru',
        'simakin-5.jpg' => 'Layar aplikasi siswa: login, chat, verifikasi, dan penilaian bulanan',
    ];

    // Gambar di seeders/images/gallery/{slug}-N.jpg jadi gallery project
    private function gallery(Project $project): void
    {
        $files = glob(database_path("seeders/images/gallery/{$project->slug}-*.jpg")) ?: [];
        if (! $files) {
            return;
        }

        $project->images()->where('image', 'like', 'projects/gallery/seed-%')->delete();
        foreach ($files as $i => $file) {
            $name = basename($file);
            $path = "projects/gallery/seed-{$name}";
            Storage::disk('public')->put($path, file_get_contents($file));
            $project->images()->create([
                'image' => $path,
                'caption' => $this->captions[$name] ?? null,
                'sort_order' => $i,
            ]);
        }
    }

    // Placeholder berwarna untuk project yang belum punya gambar di seeders/images
    private function thumbnail(string $title, int $no): string
    {
        [$bg, $accent] = [['#eef4ff', '#2f6bff'], ['#ecfdf5', '#10b981'], ['#ecfeff', '#06b6d4']][$no % 3];
        $label = e(Str::limit($title, 28, '...'));
        $lines = '';
        for ($i = 0; $i <= 8; $i++) {
            $x = $i * 60;
            $lines .= "<line x1=\"$x\" y1=\"0\" x2=\"$x\" y2=\"360\"/>";
        }
        for ($i = 0; $i <= 6; $i++) {
            $y = $i * 60;
            $lines .= "<line x1=\"0\" y1=\"$y\" x2=\"480\" y2=\"$y\"/>";
        }
        $num = str_pad((string) $no, 2, '0', STR_PAD_LEFT);

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 480 360" width="480" height="360">
<rect width="480" height="360" fill="$bg"/>
<g stroke="$accent" stroke-opacity="0.15">$lines</g>
<circle cx="400" cy="90" r="46" fill="$accent" fill-opacity="0.18"/>
<rect x="24" y="40" width="112" height="28" rx="14" fill="$accent"/>
<text x="80" y="59" text-anchor="middle" font-family="monospace" font-size="13" fill="#fff">PROJECT $num</text>
<text x="24" y="320" font-family="sans-serif" font-size="26" font-weight="600" fill="#18181b">$label</text>
</svg>
SVG;
    }
}
