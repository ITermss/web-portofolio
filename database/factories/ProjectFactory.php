<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Project>
 */
class ProjectFactory extends Factory
{
    protected $model = Project::class;

    public function definition(): array
    {
        $title = fake()->unique()->sentence(3);

        return [
            'judul' => $title,
            'slug' => Str::slug($title),
            'short_description' => fake()->sentence(10),
            'deskripsi' => fake()->paragraphs(3, true),
            'status' => 'published',
            'category_id' => Category::factory(),
            'is_featured' => false,
            'project_date' => fake()->date(),
            'project_url' => fake()->url(),
            'repository_url' => fake()->url(),
        ];
    }

    public function draft(): static
    {
        return $this->state(fn () => ['status' => 'draft']);
    }

    public function featured(): static
    {
        return $this->state(fn () => ['is_featured' => true]);
    }
}
