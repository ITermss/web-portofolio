<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_projects_returns_paginated_published_projects(): void
    {
        $category = Category::factory()->create();
        Project::factory()->count(3)->create([
            'status' => 'published',
            'category_id' => $category->id,
        ]);
        Project::factory()->draft()->create([
            'category_id' => $category->id,
        ]);

        $response = $this->getJson('/api/projects');

        $response->assertStatus(200)
            ->assertJsonCount(3, 'data')
            ->assertJsonStructure([
                'data' => [
                    '*' => ['title', 'slug', 'summary', 'thumbnail', 'category', 'technologies'],
                ],
                'links',
                'meta',
            ]);
    }

    public function test_api_project_detail_returns_single_project_by_slug(): void
    {
        $project = Project::factory()->create([
            'judul' => 'API Showcase Project',
            'status' => 'published',
        ]);

        $response = $this->getJson("/api/projects/{$project->slug}");

        $response->assertStatus(200)
            ->assertJsonPath('data.title', 'API Showcase Project')
            ->assertJsonPath('data.slug', $project->slug);
    }

    public function test_api_project_detail_returns_404_for_unknown_slug(): void
    {
        $response = $this->getJson('/api/projects/slug-tidak-ditemukan');

        $response->assertStatus(404);
    }

    public function test_api_categories_returns_categories_with_projects_count(): void
    {
        $category = Category::factory()->create(['name' => 'Mobile App']);
        Project::factory()->count(2)->create([
            'status' => 'published',
            'category_id' => $category->id,
        ]);

        $response = $this->getJson('/api/categories');

        $response->assertStatus(200)
            ->assertJsonFragment([
                'name' => 'Mobile App',
                'slug' => $category->slug,
                'projects_count' => 2,
            ]);
    }
}
