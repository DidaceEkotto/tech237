<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    protected $fillable = [
        'user_id',
        'category_id',
        'game_id',
        'title',
        'slug',
        'summary',
        'content',
        'type',
        'featured_image',
        'video_url',
        'platforms_json',
        'score',
        'pros_json',
        'cons_json',
        'is_featured',
        'is_published',
        'views_count',
        'published_at',
    ];

    protected $appends = ['date_formatted'];

    protected function casts(): array
    {
        return [
            'platforms_json' => 'array',
            'pros_json' => 'array',
            'cons_json' => 'array',
            'score' => 'integer',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
            'views_count' => 'integer',
            'published_at' => 'datetime',
        ];
    }

    public function getDateFormattedAttribute(): string
    {
        $dt = $this->published_at ?? $this->created_at;
        return $dt ? $dt->diffForHumans() : 'Récemment';
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function game()
    {
        return $this->belongsTo(Game::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class)->whereNull('parent_id')->latest();
    }

    public function allComments()
    {
        return $this->hasMany(Comment::class);
    }
}
