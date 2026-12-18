<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
    ];

    protected static function booted(): void
    {
        static::saving(function (Category $category) {
            if (blank($category->slug) && filled($category->name)) {
                $category->slug = Str::slug($category->name);
            }
        });

        static::saved(function () {
            Cache::forget('portfolio.categories');
            Cache::forget('portfolio.featured');
        });

        static::deleted(function () {
            Cache::forget('portfolio.categories');
            Cache::forget('portfolio.featured');
        });
    }

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }
}