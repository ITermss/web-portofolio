<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Project;
use App\Models\ProjectImage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class PostTableSeeder extends Seeder
{
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        if (Schema::hasTable('project_images')) {
            ProjectImage::truncate();
        }
        if (Schema::hasTable('project_skill')) {
            DB::table('project_skill')->truncate();
        }
        if (Schema::hasTable('project_technology')) {
            DB::table('project_technology')->truncate();
        }
        Project::truncate();
        Schema::enableForeignKeyConstraints();

        $categoryIds = Schema::hasTable('categories')
            ? Category::pluck('id')->all()
            : [];

        for ($i = 1; $i <= 20; $i++) {
            $judul = 'Post Judul Ke-' . $i;
            Project::create([
                'judul'             => $judul,
                'slug'              => Str::slug($judul),
                'deskripsi'         => 'Deskripsi untuk post judul ke-' . $i,
                'short_description' => 'Ringkasan untuk post judul ke-' . $i,
                'status'            => 'published',
                'is_featured'       => $i <= 6,
                'category_id'       => ! empty($categoryIds) ? $categoryIds[($i - 1) % count($categoryIds)] : null,
                'project_date'      => now()->subDays(20 - $i)->toDateString(),
            ]);
        }
    }
}
