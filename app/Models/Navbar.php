<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Navbar extends Model
{
    protected $fillable = [
        'slug', 'title', 'category', 'category_label', 'tech',
        'preview_mode', 'preview_width', 'preview_height',
        'description_short', 'description_long', 'keywords',
        'code_html', 'code_css', 'code_js',
        'order', 'is_featured', 'is_published',
    ];

    protected function casts(): array
    {
        return [
            'keywords' => 'array',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true)->orderBy('order');
    }

    public function scopeSearch($query, ?string $term)
    {
        if (! $term) {
            return $query;
        }

        return $query->where(function ($q) use ($term) {
            $q->where('title', 'like', "%{$term}%")
              ->orWhere('description_short', 'like', "%{$term}%")
              ->orWhere('keywords', 'like', "%{$term}%");
        });
    }

    public function getDemoUrlAttribute(): string
    {
        return asset("demos/{$this->slug}/index.html");
    }
}