<?php

namespace Tests\Feature;

use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_projects_page_lists_published_project(): void
    {
        Project::factory()->published()->create(['title' => 'Project Terbit Uji']);

        $this->get('/projects')
            ->assertOk()
            ->assertSee('Project Terbit Uji');
    }

    public function test_projects_page_hides_draft_project(): void
    {
        Project::factory()->draft()->create(['title' => 'Project Draft Uji']);

        $this->get('/projects')
            ->assertOk()
            ->assertDontSee('Project Draft Uji');
    }

    public function test_project_detail_opens_by_slug(): void
    {
        $project = Project::factory()->published()->create(['title' => 'Project Detail Uji']);

        $this->get('/projects/' . $project->slug)
            ->assertOk()
            ->assertSee('Project Detail Uji');
    }

    public function test_unknown_project_slug_returns_404(): void
    {
        $this->get('/projects/slug-yang-tidak-ada')->assertNotFound();
    }
}
