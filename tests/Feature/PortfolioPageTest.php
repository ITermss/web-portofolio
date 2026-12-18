<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_renders_successfully(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_portfolio_page_lists_only_published_projects(): void
    {
        $category = Category::factory()->create(['name' => 'Web App']);
        $published = Project::factory()->create([
            'judul' => 'Published Portfolio App',
            'status' => 'published',
            'category_id' => $category->id,
        ]);
        $draft = Project::factory()->draft()->create([
            'judul' => 'Hidden Draft Project',
            'category_id' => $category->id,
        ]);

        $response = $this->get('/portfolio');

        $response->assertStatus(200);
        $response->assertSee($published->judul);
        $response->assertDontSee($draft->judul);
    }

    public function test_project_detail_page_renders_for_published_project(): void
    {
        $project = Project::factory()->create([
            'judul' => 'Detail Showcase Project',
            'status' => 'published',
        ]);

        $response = $this->get("/projects/{$project->slug}");

        $response->assertStatus(200);
        $response->assertSee($project->judul);
    }

    public function test_project_detail_returns_404_for_unknown_slug(): void
    {
        $response = $this->get('/projects/slug-yang-tidak-ada');

        $response->assertStatus(404);
    }
}
