<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Project;
use App\Models\Technology;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class SearchFilterSortTest extends TestCase
{
    use RefreshDatabase;

    private Category $web;
    private Category $mobile;
    private Technology $laravel;
    private Technology $flutter;

    protected function setUp(): void
    {
        parent::setUp();

        $this->web = Category::create(['name' => 'Web App']);
        $this->mobile = Category::create(['name' => 'Mobile App']);
        $this->laravel = Technology::create(['name' => 'Laravel']);
        $this->flutter = Technology::create(['name' => 'Flutter']);
    }

    private function project(string $title, array $extra = [], array $tech = []): Project
    {
        $project = Project::create(array_merge([
            'title' => $title,
            'description' => 'Deskripsi ' . $title,
            'status' => 'published',
            'category_id' => $this->web->id,
        ], $extra));
        $project->technologies()->attach(collect($tech)->pluck('id'));

        return $project;
    }

    public function test_slug_category_and_technology_dibuat_otomatis(): void
    {
        $this->assertSame('web-app', $this->web->slug);
        $this->assertSame('laravel', $this->laravel->slug);
    }

    public function test_tanpa_parameter_semua_published_tampil_draft_tidak(): void
    {
        $this->project('Blog Laravel');
        $this->project('Kasir Flutter');
        $this->project('Rahasia Draft', ['status' => 'draft']);

        $this->get('/projects')
            ->assertOk()
            ->assertSee('Blog Laravel')
            ->assertSee('Kasir Flutter')
            ->assertDontSee('Rahasia Draft')
            ->assertSee('2 hasil ditemukan');
    }

    public function test_search_mencari_di_judul_dan_deskripsi(): void
    {
        $this->project('Blog Pribadi', ['short_description' => 'Dibuat dengan Laravel']);
        $this->project('Toko Online');

        $this->get('/projects?search=laravel')
            ->assertSee('Blog Pribadi')
            ->assertDontSee('Toko Online')
            ->assertSee('1 hasil ditemukan');
    }

    public function test_search_dan_filter_bekerja_bersama(): void
    {
        $this->project('Aplikasi Laravel Web', [], [$this->laravel]);
        $this->project('Aplikasi Laravel Mobile', ['category_id' => $this->mobile->id], [$this->laravel]);
        $this->project('Aplikasi Flutter Mobile', ['category_id' => $this->mobile->id], [$this->flutter]);

        $this->get('/projects?category=mobile-app')
            ->assertSee('Aplikasi Laravel Mobile')
            ->assertSee('Aplikasi Flutter Mobile')
            ->assertDontSee('Aplikasi Laravel Web');

        $this->get('/projects?technology=laravel')
            ->assertSee('Aplikasi Laravel Web')
            ->assertSee('Aplikasi Laravel Mobile')
            ->assertDontSee('Aplikasi Flutter Mobile');

        $this->get('/projects?search=aplikasi&category=mobile-app&technology=flutter')
            ->assertSee('Aplikasi Flutter Mobile')
            ->assertDontSee('Aplikasi Laravel Mobile')
            ->assertSee('1 hasil ditemukan');
    }

    public function test_hasil_kosong_menampilkan_pesan_dan_tombol_reset(): void
    {
        $this->project('Blog Laravel');

        $this->get('/projects?search=tidakada')
            ->assertSee('Tidak ada project yang cocok.')
            ->assertSee('0 hasil ditemukan')
            ->assertSee('Reset');
    }

    public function test_sort_az_dan_tanggal_project(): void
    {
        $this->project('Charlie', ['project_date' => '2026-01-10']);
        $this->project('Alpha', ['project_date' => '2025-05-01']);
        $this->project('Bravo');

        $this->get('/projects?sort=az')->assertSeeInOrder(['Alpha', 'Bravo', 'Charlie']);
        // project_date terbaru dulu, yang kosong paling akhir
        $this->get('/projects?sort=tanggal')->assertSeeInOrder(['Charlie', 'Alpha', 'Bravo']);
    }

    public function test_pagination_9_per_halaman_dan_query_string_terjaga(): void
    {
        foreach (range(1, 12) as $i) {
            $this->project('Laravel Project ' . $i, [], [$this->laravel]);
        }

        $response = $this->get('/projects?search=laravel&technology=laravel&sort=az');
        $this->assertCount(9, $response->viewData('projects'));
        $response->assertSee('search=laravel&amp;technology=laravel&amp;sort=az&amp;page=2', false);

        $page2 = $this->get('/projects?search=laravel&technology=laravel&sort=az&page=2');
        $this->assertCount(3, $page2->viewData('projects'));
    }

    public function test_tidak_ada_query_n_plus_1(): void
    {
        foreach (range(1, 9) as $i) {
            $this->project('Project ' . $i, [], [$this->laravel, $this->flutter]);
        }

        DB::enableQueryLog();
        $this->get('/projects')->assertOk();
        $jumlahQuery = count(DB::getQueryLog());
        DB::disableQueryLog();
        DB::flushQueryLog();

        foreach (range(10, 18) as $i) {
            $this->project('Project ' . $i, [], [$this->laravel]);
        }

        // P13: kategori dropdown sekarang di-cache, kosongkan agar jumlah query sebanding
        Cache::forget('portfolio.categories');

        DB::enableQueryLog();
        $this->get('/projects?page=2')->assertOk();

        // Jumlah query sama walaupun data bertambah
        $this->assertSame($jumlahQuery, count(DB::getQueryLog()));
    }

    public function test_detail_memakai_slug_dan_draft_404(): void
    {
        $this->project('Laravel Blog', ['project_url' => 'https://contoh.test']);
        $this->project('Draft Saja', ['status' => 'draft']);

        $this->get('/projects/laravel-blog')->assertOk()->assertSee('Lihat Project');
        $this->get('/projects/draft-saja')->assertNotFound();
    }

    public function test_store_menyimpan_kolom_baru_slug_dan_technologies(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->post('/post/projects', [
            'title' => 'Laravel Blog',
            'category_id' => $this->web->id,
            'short_description' => 'Blog sederhana',
            'description' => 'Blog sederhana dengan Laravel',
            'status' => 'published',
            'project_date' => '2026-11-01',
            'is_featured' => '1',
            'project_url' => 'https://blog.test',
            'repository_url' => 'https://github.com/contoh/blog',
            'technologies' => [$this->laravel->id, $this->flutter->id],
        ])->assertRedirect('/post/projects');

        $project = Project::first();
        $this->assertSame('laravel-blog', $project->slug);
        $this->assertSame('Blog sederhana', $project->short_description);
        $this->assertTrue($project->is_featured);
        $this->assertSame('2026-11-01', $project->project_date->format('Y-m-d'));
        $this->assertCount(2, $project->technologies);

        // Judul sama ditolak, status di luar draft/published ditolak
        $this->actingAs($admin)->post('/post/projects', [
            'title' => 'Laravel Blog',
            'category_id' => $this->web->id,
            'description' => 'Deskripsi lain yang cukup',
            'status' => 'arsip',
        ])->assertSessionHasErrors(['title', 'status']);
    }

    public function test_update_sync_technologies(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $project = $this->project('Laravel Blog', [], [$this->laravel, $this->flutter]);

        $this->actingAs($admin)->put("/post/projects/{$project->id}", [
            'title' => 'Laravel Blog',
            'category_id' => $this->mobile->id,
            'description' => 'Deskripsi baru yang cukup',
            'status' => 'published',
            'technologies' => [$this->flutter->id],
        ])->assertRedirect('/post/projects');

        $project->refresh();
        $this->assertSame($this->mobile->id, $project->category_id);
        $this->assertSame(['Flutter'], $project->technologies->pluck('name')->all());
    }

    public function test_admin_search_dengan_filter_status(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->project('Laravel Published');
        $this->project('Laravel Draft', ['status' => 'draft']);
        $this->project('Flutter Draft', ['status' => 'draft']);

        $response = $this->actingAs($admin)->get('/post/projects?search=laravel&status=draft')
            ->assertOk()
            ->assertSee('1 hasil ditemukan');

        $this->assertSame(['Laravel Draft'], $response->viewData('projects')->pluck('title')->all());
    }
}
