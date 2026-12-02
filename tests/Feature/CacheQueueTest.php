<?php

namespace Tests\Feature;

use App\Jobs\SendContactNotification;
use App\Models\Category;
use App\Models\Contact;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Project;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class CacheQueueTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    // Menghitung query yang menyentuh tabel tertentu selama callback berjalan
    private function queriesTo(string $table, callable $fn): int
    {
        DB::flushQueryLog();
        DB::enableQueryLog();
        $fn();
        $count = collect(DB::getQueryLog())
            ->filter(fn ($q) => str_contains($q['query'], "\"$table\""))
            ->count();
        DB::disableQueryLog();

        return $count;
    }

    // ---------- CACHE ----------

    public function test_home_muatan_kedua_tidak_query_featured_dan_skills(): void
    {
        Project::factory()->create(['status' => 'published', 'is_featured' => true]);
        Skill::create(['name' => 'PHP', 'level' => 80]);

        $pertama = $this->queriesTo('projects', fn () => $this->get('/')->assertOk());
        $kedua = $this->queriesTo('projects', fn () => $this->get('/')->assertOk());

        $this->assertGreaterThan(0, $pertama);
        $this->assertSame(0, $kedua);
        $this->assertTrue(Cache::has('portfolio.featured'));
        $this->assertTrue(Cache::has('portfolio.skills'));
    }

    public function test_home_hanya_menampilkan_project_unggulan_published(): void
    {
        Project::factory()->create(['title' => 'Unggulan Tampil', 'status' => 'published', 'is_featured' => true]);
        Project::factory()->create(['title' => 'Biasa', 'status' => 'published', 'is_featured' => false]);
        Project::factory()->create(['title' => 'Draft Unggulan', 'status' => 'draft', 'is_featured' => true]);

        $this->get('/')
            ->assertSee('Unggulan Tampil')
            ->assertDontSee('Biasa')
            ->assertDontSee('Draft Unggulan');
    }

    public function test_cache_basi_tanpa_forget_lalu_fresh_setelah_admin_update(): void
    {
        $category = Category::create(['name' => 'Web']);
        $project = Project::factory()->create(['title' => 'Judul Lama', 'status' => 'published', 'is_featured' => true, 'category_id' => $category->id]);
        $this->get('/')->assertSee('Judul Lama');

        // Ubah langsung di DB: cache tertinggal (basi)
        DB::table('projects')->where('id', $project->id)->update(['title' => 'Judul Basi']);
        $this->get('/')->assertSee('Judul Lama')->assertDontSee('Judul Basi');

        // Lewat controller admin: forget dipanggil, data langsung fresh
        $this->actingAs($this->admin())
            ->put(route('post.projects.update', $project), [
                'title' => 'Judul Baru',
                'description' => 'Deskripsi cukup panjang',
                'category_id' => $category->id,
                'status' => 'published',
                'is_featured' => 1,
            ])
            ->assertRedirect();

        $this->assertFalse(Cache::has('portfolio.featured'));
        $this->get('/')->assertSee('Judul Baru');
    }

    public function test_destroy_project_menghapus_cache_featured(): void
    {
        $project = Project::factory()->create(['status' => 'published', 'is_featured' => true]);
        $this->get('/');
        $this->assertTrue(Cache::has('portfolio.featured'));

        $this->actingAs($this->admin())->delete(route('post.projects.destroy', $project));

        $this->assertFalse(Cache::has('portfolio.featured'));
    }

    public function test_ubah_kategori_menghapus_dua_key(): void
    {
        $category = Category::create(['name' => 'Web']);
        Cache::put('portfolio.categories', 'x', 60);
        Cache::put('portfolio.featured', 'x', 60);

        $category->update(['name' => 'Web Modern']);

        $this->assertFalse(Cache::has('portfolio.categories'));
        $this->assertFalse(Cache::has('portfolio.featured'));
    }

    public function test_projects_dropdown_kategori_di_cache_tetapi_filter_tetap_dinamis(): void
    {
        $web = Category::create(['name' => 'Web']);
        $mobile = Category::create(['name' => 'Mobile']);
        Project::factory()->create(['title' => 'Proyek Web', 'status' => 'published', 'category_id' => $web->id]);
        Project::factory()->create(['title' => 'Proyek Mobile', 'status' => 'published', 'category_id' => $mobile->id]);

        $this->get('/projects')->assertOk();
        $this->assertTrue(Cache::has('portfolio.categories'));
        // Query daftar kategori untuk dropdown tidak jalan lagi (key sudah di-cache)
        $dropdown = collect();
        DB::enableQueryLog();
        $this->get('/projects?category=web')->assertOk();
        $dropdown = collect(DB::getQueryLog())->filter(fn ($q) => $q['query'] === 'select * from "categories" order by "name" asc');
        DB::disableQueryLog();
        $this->assertCount(0, $dropdown);
        $this->get('/projects?category=web')->assertSee('Proyek Web')->assertDontSee('Proyek Mobile');
    }

    public function test_skill_baru_menghapus_cache_skills(): void
    {
        Cache::put('portfolio.skills', 'x', 60);
        Skill::create(['name' => 'Vue', 'level' => 60]);

        $this->assertFalse(Cache::has('portfolio.skills'));
    }

    public function test_experience_dan_education_di_cache_dan_di_invalidate(): void
    {
        Experience::create(['title' => 'Magang', 'organization' => 'PT Maju']);
        Education::create(['institution' => 'UGM', 'program' => 'TRPL']);

        $this->get('/experience')->assertSee('Magang');
        $this->get('/education')->assertSee('UGM');
        $this->assertTrue(Cache::has('portfolio.experiences'));
        $this->assertTrue(Cache::has('portfolio.educations'));
        $this->assertSame(0, $this->queriesTo('experiences', fn () => $this->get('/experience')));

        Experience::create(['title' => 'Asisten Lab', 'organization' => 'UGM']);
        $this->assertFalse(Cache::has('portfolio.experiences'));
        $this->get('/experience')->assertSee('Asisten Lab');
    }

    // Store array tidak men-serialize, jadi test ini memakai store database seperti di aplikasi nyata
    public function test_cache_database_menyimpan_dan_membaca_kembali_model_eloquent(): void
    {
        config(['cache.default' => 'database']);
        $category = Category::create(['name' => 'Web']);
        Project::factory()->create(['status' => 'published', 'is_featured' => true, 'category_id' => $category->id]);

        $this->get('/')->assertOk();
        $this->get('/')->assertOk();

        $this->assertInstanceOf(Project::class, Cache::get('portfolio.featured')->first());
    }

    // ---------- WIDGET ADMIN ----------

    public function test_widget_status_cache_dan_tombol_bersihkan(): void
    {
        $admin = $this->admin();
        $this->get('/');

        $this->actingAs($admin)->get(route('post.dashboard'))
            ->assertOk()
            ->assertSee('Status Cache')
            ->assertSee('Tersimpan');

        $this->actingAs($admin)->post(route('post.cache.clear'))->assertRedirect();

        $this->assertFalse(Cache::has('portfolio.featured'));
        $this->actingAs($admin)->get(route('post.dashboard'))->assertSee('Kosong');
    }

    public function test_bersihkan_cache_tidak_menghapus_key_lain(): void
    {
        Cache::put('key.lain', 'aman', 60);

        $this->actingAs($this->admin())->post(route('post.cache.clear'));

        $this->assertSame('aman', Cache::get('key.lain'));
    }

    public function test_user_biasa_tidak_boleh_bersihkan_cache(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('post.cache.clear'))
            ->assertForbidden();
    }

    public function test_widget_menampilkan_jumlah_job_pending_dan_gagal(): void
    {
        DB::table('jobs')->insert([
            'queue' => 'default', 'payload' => '{}', 'attempts' => 0,
            'available_at' => now()->timestamp, 'created_at' => now()->timestamp,
        ]);
        DB::table('failed_jobs')->insert([
            'uuid' => 'abc-123', 'connection' => 'database', 'queue' => 'default',
            'payload' => '{}', 'exception' => 'x', 'failed_at' => now(),
        ]);

        $this->actingAs($this->admin())->get(route('post.dashboard'))
            ->assertOk()
            ->assertViewHas('pendingJobs', 1)
            ->assertViewHas('failedJobs', 1);
    }

    // ---------- QUEUE ----------

    public function test_kirim_form_contact_menyimpan_dan_dispatch_job(): void
    {
        Queue::fake();

        $this->post('/contact', [
            'name' => 'Budi',
            'email' => 'budi@example.com',
            'message' => 'Halo, tertarik dengan project kamu.',
        ])->assertRedirect()->assertSessionHas('success');

        $this->assertDatabaseHas('contacts', ['name' => 'Budi']);
        Queue::assertPushed(SendContactNotification::class, fn ($job) => $job->contact->name === 'Budi');
    }

    public function test_validasi_gagal_tidak_dispatch_job(): void
    {
        Queue::fake();

        $this->post('/contact', ['name' => '', 'email' => 'salah', 'message' => 'pendek'])
            ->assertSessionHasErrors(['name', 'email', 'message']);

        Queue::assertNothingPushed();
    }

    public function test_job_handle_menulis_log_dengan_nama_pengirim(): void
    {
        $contact = Contact::create([
            'name' => 'Sari', 'email' => 's@example.com', 'message' => 'Pesan uji coba job.',
        ]);

        Log::shouldReceive('info')
            ->once()
            ->with('Pesan baru dari Sari', ['contact_id' => $contact->id]);

        (new SendContactNotification($contact))->handle();
    }

    public function test_job_failed_menulis_error_dengan_id_pesan(): void
    {
        $contact = Contact::create([
            'name' => 'Sari', 'email' => 's@example.com', 'message' => 'Pesan uji coba job.',
        ]);

        Log::shouldReceive('error')
            ->once()
            ->withArgs(fn ($msg) => str_contains($msg, "#{$contact->id}") && str_contains($msg, 'Simulasi gagal'));

        (new SendContactNotification($contact))->failed(new \Exception('Simulasi gagal'));
    }

    public function test_job_dicoba_dua_kali_sebelum_gagal(): void
    {
        $contact = Contact::create([
            'name' => 'Sari', 'email' => 's@example.com', 'message' => 'Pesan uji coba job.',
        ]);

        $this->assertSame(2, (new SendContactNotification($contact))->tries);
    }
}
