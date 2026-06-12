<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'color',
        'icon',
    ];

    public function articles()
    {
        return $this->hasMany(Article::class);
    }

    public function publishedArticles()
    {
        return $this->hasMany(Article::class)->where('is_published', true);
    }

    /**
     * Map color name to CSS class/hex
     */
    public function getColorClassAttribute(): string
    {
        return match($this->color) {
            'pink'     => 'feature-card-pink',
            'teal'     => 'feature-card-teal',
            'lavender' => 'feature-card-lavender',
            'peach'    => 'feature-card-peach',
            'ochre'    => 'feature-card-ochre',
            default    => 'feature-card-cream',
        };
    }

    public function getColorHexAttribute(): string
    {
        return match($this->color) {
            'pink'     => '#ff4d8b',
            'teal'     => '#1a3a3a',
            'lavender' => '#b8a4ed',
            'peach'    => '#ffb084',
            'ochre'    => '#e8b94a',
            default    => '#f5f0e0',
        };
    }
}
