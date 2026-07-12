<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Post extends Model
{
    protected $fillable = [
        'title',
        'content',
        'image',
        'publisher',
        'category',
        'published',
        'published_at',
    ];

    protected $casts = [
        'published_at' => 'date',
    ];

    public function getExcerptAttribute(): string
    {
        return Str::limit(strip_tags($this->content), 130);
    }
}
