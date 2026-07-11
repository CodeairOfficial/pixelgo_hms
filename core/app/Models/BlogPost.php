<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use App\Helpers\MarkdownHelper;

class BlogPost extends Model
{
    protected $table = 'blog_posts';

    protected $guarded = ['id'];

    protected $casts = [
        'tags' => 'array',
        'is_published' => 'boolean',
        'published_at' => 'datetime',
        'views' => 'integer',
        'reading_time_minutes' => 'integer',
    ];

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($post) {
            if (empty($post->slug) && !empty($post->title)) {
                $slug = Str::slug($post->title);
                // Ensure uniqueness
                $count = static::where('slug', $slug)->where('id', '!=', $post->id ?? 0)->count();
                $post->slug = $count > 0 ? "{$slug}-" . uniqid() : $slug;
            }

            if (!empty($post->content_md)) {
                $post->content_html = MarkdownHelper::parse($post->content_md);
                $wordCount = str_word_count(strip_tags($post->content_md));
                $post->reading_time_minutes = max(1, ceil($wordCount / 200));
            }

            if (empty($post->excerpt) && !empty($post->content_md)) {
                $cleanText = strip_tags(MarkdownHelper::parse($post->content_md));
                $post->excerpt = Str::limit(trim(preg_replace('/\s+/', ' ', $cleanText)), 160);
            }

            if ($post->is_published && empty($post->published_at)) {
                $post->published_at = now();
            }
        });
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true)->whereNotNull('published_at')->where('published_at', '<=', now());
    }

    public function scopePopular($query)
    {
        return $query->orderBy('views', 'desc');
    }

    public function scopeRecent($query)
    {
        return $query->orderBy('published_at', 'desc');
    }

    public function getCategoryBadgeAttribute()
    {
        $colors = [
            'SaaS Insights' => 'badge--primary',
            'Revenue AI' => 'badge--success',
            'POS & KDS' => 'badge--info',
            'Product Updates' => 'badge--warning',
            'Hospitality Tech' => 'badge--dark',
        ];
        $badgeClass = $colors[$this->category] ?? 'badge--primary';
        return '<span class="badge ' . $badgeClass . '">' . e($this->category) . '</span>';
    }

    public function getCoverImageUrlAttribute()
    {
        if ($this->cover_image && file_exists(getFilePath('blog') . '/' . $this->cover_image)) {
            return getImage(getFilePath('blog') . '/' . $this->cover_image);
        }
        return null;
    }
}
