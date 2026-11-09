<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\ProjectImage;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

// Pengujian P10: dashboard, upload thumbnail/avatar, gallery, dan detail publik
class DashboardUploadGalleryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    // Gambar PNG palsu dengan ukuran tertentu (tanpa ekstensi GD):
    // cukup signature + header IHDR, sudah bisa dibaca getimagesize() dan dikenali sebagai image/png
    private function png(string $name, int $width, int $height): UploadedFile
    {
        $ihdr = 'IHDR' . pack('NNCCCCC', $width, $height, 8, 2, 0, 0, 0);
        $bytes = "\x89PNG\r\n\x1a\n"
            . pack('N', 13) . $ihdr . pack('N', crc32($ihdr))
            . pack('N', 0) . 'IEND' . pack('N', crc32('IEND'));

        return UploadedFile::fake()->createWithContent($name, $bytes);
    }

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    private function projectData(array $extra = []): array
    {
        return array_merge([
            'title' => 'Project Uji Upload',
            'description' => 'Deskripsi project uji upload',
            'status' => 'published',
        ], $extra);
    }

    public function test_dashboard_shows_published_and_draft_counts(): void
    {
        Project::factory()->count(3)->create(['status' => 'published']);
        Project::factory()->count(2)->create(['status' => 'draft']);
        Skill::create(['name' => 'Laravel', 'level' => 90]);

        $this->actingAs(User::factory()->create())
            ->get('/post/dashboard')
            ->assertOk()
            ->assertViewHas('totalProjects', 5)
            ->assertViewHas('publishedProjects', 3)
            ->assertViewHas('draftProjects', 2)
            ->assertSee('Skill Teratas')
            ->assertSee('Laravel: 90%');
    }

    public function test_thumbnail_is_stored_and_old_file_deleted_on_update(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post('/post/projects', $this->projectData([
            'thumbnail' => $this->png('a.png', 800, 600),
        ]))->assertRedirect();

        $project = Project::first();
        $old = $project->thumbnail;
        Storage::disk('public')->assertExists($old);

        $this->actingAs($admin)->put("/post/projects/{$project->id}", $this->projectData([
            'thumbnail' => $this->png('b.png', 800, 600),
        ]))->assertRedirect();

        Storage::disk('public')->assertMissing($old);
        Storage::disk('public')->assertExists($project->fresh()->thumbnail);
    }

    public function test_thumbnail_too_small_or_not_image_is_rejected(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post('/post/projects', $this->projectData([
            'thumbnail' => $this->png('kecil.png', 200, 200),
        ]))->assertSessionHasErrors('thumbnail');

        $this->actingAs($admin)->post('/post/projects', $this->projectData([
            'thumbnail' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
        ]))->assertSessionHasErrors('thumbnail');

        $this->assertDatabaseCount('projects', 0);
    }

    public function test_avatar_upload_validates_size_and_deletes_old_file(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->patch('/post/profile-saya/avatar', [
            'avatar' => $this->png('kecil.png', 150, 150),
        ])->assertSessionHasErrors('avatar');

        $this->actingAs($user)->patch('/post/profile-saya/avatar', [
            'avatar' => $this->png('foto1.png', 300, 300),
        ])->assertRedirect();
        $old = $user->fresh()->avatar;
        Storage::disk('public')->assertExists($old);

        $this->actingAs($user)->patch('/post/profile-saya/avatar', [
            'avatar' => $this->png('foto2.png', 300, 300),
        ])->assertRedirect();

        Storage::disk('public')->assertMissing($old);
        Storage::disk('public')->assertExists($user->fresh()->avatar);
    }

    public function test_gallery_limit_caption_and_delete(): void
    {
        $admin = $this->admin();
        $project = Project::factory()->create();

        $files = array_map(fn ($i) => $this->png("g{$i}.png", 400, 300), range(1, 10));
        $this->actingAs($admin)->post("/post/projects/{$project->id}/images", ['images' => $files])
            ->assertRedirect();
        $this->assertSame(10, $project->images()->count());

        // Gambar ke-11 ditolak
        $this->actingAs($admin)->post("/post/projects/{$project->id}/images", [
            'images' => [$this->png('g11.png', 400, 300)],
        ])->assertSessionHasErrors('images');
        $this->assertSame(10, $project->images()->count());

        // Edit caption
        $image = $project->images()->first();
        $this->actingAs($admin)->put("/post/projects/{$project->id}/images/{$image->id}", [
            'caption' => 'Halaman utama',
        ])->assertRedirect();
        $this->assertSame('Halaman utama', $image->fresh()->caption);

        // Gambar milik project lain tidak bisa diubah lewat URL project ini
        $other = ProjectImage::create(['project_id' => Project::factory()->create()->id, 'image' => 'x.png']);
        $this->actingAs($admin)->put("/post/projects/{$project->id}/images/{$other->id}", ['caption' => 'x'])
            ->assertNotFound();

        // Hapus satu gambar: file dan baris database hilang
        $this->actingAs($admin)->delete("/post/projects/{$project->id}/images/{$image->id}")->assertRedirect();
        Storage::disk('public')->assertMissing($image->image);
        $this->assertSame(9, $project->images()->count());
    }

    public function test_force_delete_removes_thumbnail_and_gallery_files(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin)->post('/post/projects', $this->projectData([
            'thumbnail' => $this->png('a.png', 800, 600),
        ]));
        $project = Project::first();
        $this->actingAs($admin)->post("/post/projects/{$project->id}/images", [
            'images' => [$this->png('g1.png', 400, 300)],
        ]);
        $gallery = $project->images()->value('image');

        // Soft delete: file masih ada (bisa di-restore)
        $this->actingAs($admin)->delete("/post/projects/{$project->id}");
        Storage::disk('public')->assertExists($project->thumbnail);

        // Hapus permanen: semua file ikut hilang
        $this->actingAs($admin)->delete("/post/projects/{$project->id}/force-delete");
        Storage::disk('public')->assertMissing($project->thumbnail);
        Storage::disk('public')->assertMissing($gallery);
        $this->assertDatabaseCount('project_images', 0);
    }

    public function test_public_detail_by_slug(): void
    {
        $published = Project::create($this->projectData(['title' => 'Toko Online Kopi']));
        $draft = Project::create($this->projectData(['title' => 'Project Rahasia', 'status' => 'draft']));

        $this->assertSame('toko-online-kopi', $published->slug);

        $this->get('/projects/toko-online-kopi')->assertOk()->assertSee('Toko Online Kopi');
        $this->get("/projects/{$draft->slug}")->assertNotFound();
    }

    public function test_experience_page_is_public(): void
    {
        $this->get('/experience')->assertOk()->assertSee('Pengalaman');
    }
}
