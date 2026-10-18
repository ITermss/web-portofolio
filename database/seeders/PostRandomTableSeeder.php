<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Project;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class PostRandomTableSeeder extends Seeder
{
    public function run(): void
    {
        $nomor = range(1, 25);
        shuffle($nomor);

        $categoryIds = Schema::hasTable('categories')
            ? Category::pluck('id')->all()
            : [];

        foreach ($nomor as $index => $i) {
            $judul = 'Post acak ke-' . $i;
            Project::create([
                'judul'             => $judul,
                'slug'              => Str::slug($judul),
                'deskripsi'         => 'Deskripsi untuk post acak ke-' . $i,
                'short_description' => 'Ringkasan untuk post acak ke-' . $i,
                'status'            => $index % 5 === 0 ? 'draft' : 'published',
                'is_featured'       => false,
                'category_id'       => ! empty($categoryIds) ? $categoryIds[$index % count($categoryIds)] : null,
                'project_date'      => now()->subDays($i)->toDateString(),
            ]);
        }
    }
}
