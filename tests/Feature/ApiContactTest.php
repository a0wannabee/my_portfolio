<?php

namespace Tests\Feature;

use App\Models\Contact;
use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiContactTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_projects_cuma_published_dan_format_resource(): void
    {
        Project::factory()->create(['title' => 'Tampil', 'status' => 'published']);
        Project::factory()->create(['title' => 'Rahasia', 'status' => 'draft']);

        $this->getJson('/api/projects')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonStructure(['data' => [['title', 'slug', 'summary', 'thumbnail', 'category', 'technologies']], 'links', 'meta'])
            ->assertJsonMissing(['title' => 'Rahasia']);
    }

    public function test_api_slug_salah_404_json(): void
    {
        $this->get('/api/projects/tidak-ada')
            ->assertNotFound()
            ->assertHeader('Content-Type', 'application/json');
    }

    public function test_api_kena_429_di_request_ke_61(): void
    {
        for ($i = 0; $i < 60; $i++) {
            $this->getJson('/api/projects')->assertOk();
        }
        $this->getJson('/api/projects')->assertStatus(429)->assertHeader('Retry-After');
    }

    public function test_contact_ke_4_ditolak(): void
    {
        $data = ['name' => 'Budi', 'email' => 'budi@example.com', 'message' => 'Halo, ini pesan uji.'];

        for ($i = 0; $i < 3; $i++) {
            $this->post('/contact', $data)->assertRedirect();
        }
        $this->post('/contact', $data)->assertStatus(429);
        $this->assertSame(3, Contact::count());
    }

    public function test_admin_contacts_tamu_ke_login_dan_buka_pesan_jadi_dibaca(): void
    {
        $contact = Contact::create(['name' => 'A', 'email' => 'a@example.com', 'message' => 'Pesan panjang sekali']);

        $this->get('/post/contacts')->assertRedirect('/login');

        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)->get('/post/contacts/'.$contact->id)->assertOk();
        $this->assertTrue($contact->fresh()->is_read);
    }
}
