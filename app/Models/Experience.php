<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Experience extends Model
{
    protected $table = 'experiences';

    protected $fillable = [
        'title',
        'type',
        'role',
        'description',
        'tags',
        'sort_order',
    ];

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget('portfolio.experiences'));
        static::deleted(fn () => Cache::forget('portfolio.experiences'));
    }

    public function tagList(): array
    {
        if (blank($this->tags)) {
            return [];
        }

        return array_values(array_filter(array_map('trim', explode(',', $this->tags))));
    }
}
