<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Skill;
use App\Models\Technology;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['portfolio.featured', 'portfolio.categories', 'portfolio.skills', 'portfolio.educations', 'portfolio.experiences'] as $key) {
            Cache::forget($key);
        }
        if (Schema::hasTable('categories')) {
            foreach (['Web Development', 'Backend Engineering', 'Mobile App', 'UI/UX Design'] as $catName) {
                Category::firstOrCreate(
                    ['slug' => Str::slug($catName)],
                    ['name' => $catName]
                );
            }
        }

        if (Schema::hasTable('skills')) {
            foreach (['Laravel', 'PHP', 'MySQL', 'REST API', 'JavaScript', 'Bootstrap'] as $skillName) {
                Skill::firstOrCreate(
                    ['name' => $skillName],
                    ['level' => 85]
                );
            }
        }

        if (Schema::hasTable('technologies')) {
            foreach (['Laravel', 'PHP', 'MySQL', 'Tailwind CSS', 'Bootstrap 5', 'Alpine.js'] as $techName) {
                Technology::firstOrCreate(
                    ['slug' => Str::slug($techName)],
                    ['name' => $techName]
                );
            }
        }

        $this->call([
            PostTableSeeder::class,
            PostRandomTableSeeder::class,
        ]);

        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name'     => 'Ramos',
                'password' => Hash::make('password123'),
            ]
        );
    }
}
