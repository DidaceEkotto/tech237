<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'cover_image',
        'developer',
        'publisher',
        'release_date',
        'platforms_json',
        'status',
        'rank_order',
        'summary',
        'is_featured',
    ];

    protected function casts(): array
    {
        return [
            'release_date' => 'date',
            'platforms_json' => 'array',
            'rank_order' => 'integer',
            'is_featured' => 'boolean',
        ];
    }

    public function articles()
    {
        return $this->hasMany(Article::class);
    }

    public function forumTopics()
    {
        return $this->hasMany(ForumTopic::class);
    }
}
