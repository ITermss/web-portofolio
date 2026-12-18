<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Education extends Model
{
    protected $table = 'educations';

    protected $fillable = [
        'institution',
        'degree',
        'faculty',
        'location',
        'period',
        'status_text',
        'badge_code',
        'sort_order',
    ];

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget('portfolio.educations'));
        static::deleted(fn () => Cache::forget('portfolio.educations'));
    }
}
