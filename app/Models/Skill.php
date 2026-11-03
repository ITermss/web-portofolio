<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\Cache;

class Skill extends Model
{
    protected $fillable = ['name', 'level'];

    protected static function booted(): void
    {
        static::saved(function () {
            Cache::forget('portfolio.skills');
            Cache::forget('portfolio.featured');
        });

        static::deleted(function () {
            Cache::forget('portfolio.skills');
            Cache::forget('portfolio.featured');
        });
    }

    public function projects(): BelongsToMany
    {
        return $this->belongsToMany(Project::class)->withTimestamps();
    }
}
