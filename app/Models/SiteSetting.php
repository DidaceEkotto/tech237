<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $fillable = [
        'site_name',
        'tagline',
        'logo',
        'meta_description',
        'social_youtube',
        'social_twitch',
        'social_twitter',
        'social_instagram',
    ];

    public static function current(): self
    {
        return self::first() ?? new self([
            'site_name' => 'JV237',
            'tagline' => "le site d'actualité des jeux vidéo & tech",
            'meta_description' => 'Actualités jeux vidéo, tests, soluces, vidéos et forums communautaires.',
        ]);
    }
}
