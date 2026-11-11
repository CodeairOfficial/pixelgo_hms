<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\Frontend;
use Illuminate\Http\Request;

class BlogController extends Controller
{

    /** No-cache headers — same reason as SiteController@index (2026-11-10):
     * these pages are single self-contained responses (CSS+JS inlined)
     * served over a flaky tunnel to phones; never let a proxy/browser
     * cache serve a stale copy again. */
    private function noCache($view, $data = [])
    {
        return response()->view($view, $data)
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }

    public function index(Request $request)
    {

        $pageTitle = 'Engineering & Hospitality SaaS Insights';
        $search = $request->search;
        $category = $request->category;
        $tag = $request->tag;

        $query = BlogPost::published()->latest('published_at');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%$search%")
                  ->orWhere('excerpt', 'like', "%$search%")
                  ->orWhere('content_md', 'like', "%$search%")
                  ->orWhere('tags', 'like', "%$search%");
            });
        }

        if ($category && $category !== 'all') {
            $query->where('category', $category);
        }

        if ($tag) {
            $query->where('tags', 'like', "%\"$tag\"%")
                  ->orWhere('tags', 'like', "%$tag%");
        }

        $posts = $query->paginate(9);

        // Fetch categories and their counts for the filter bar
        $categories = BlogPost::published()
            ->selectRaw('category, count(*) as count')
            ->groupBy('category')
            ->pluck('count', 'category')
            ->toArray();

        // Top tags across published posts
        $recentPosts = BlogPost::published()->latest('published_at')->take(4)->get();
        $popularPosts = BlogPost::published()->popular()->take(4)->get();

        return $this->noCache('Template::blog.index', compact('pageTitle', 'posts', 'categories', 'recentPosts', 'popularPosts', 'search', 'category', 'tag'));
    }

    public function detail($slug)
    {
        $post = BlogPost::published()->where('slug', $slug)->first();

        // Fallback for legacy Frontend elements if not found in blog_posts
        if (!$post) {
            $legacyBlog = Frontend::where('slug', $slug)->where('data_keys', 'blog.element')->first();
            if ($legacyBlog) {
                // Migrate on the fly or render legacy
                $pageTitle = @$legacyBlog->data_values->title ?: 'Blog Detail';
                return $this->noCache('Template::blog_details', ['blog' => $legacyBlog, 'pageTitle' => $pageTitle]);
            }
            abort(404);
        }

        // Increment views safely
        $post->increment('views');

        $pageTitle = $post->title;
        
        // Related posts in same category or overlapping tags
        $relatedPosts = BlogPost::published()
            ->where('id', '!=', $post->id)
            ->where(function($q) use ($post) {
                $q->where('category', $post->category);
                if (is_array($post->tags)) {
                    foreach ($post->tags as $t) {
                        $q->orWhere('tags', 'like', "%$t%");
                    }
                }
            })
            ->take(3)
            ->get();

        if ($relatedPosts->count() < 3) {
            $additional = BlogPost::published()
                ->where('id', '!=', $post->id)
                ->whereNotIn('id', $relatedPosts->pluck('id'))
                ->take(3 - $relatedPosts->count())
                ->get();
            $relatedPosts = $relatedPosts->merge($additional);
        }

        $seoContents = (object)[
            'title' => $post->meta_title ?: $post->title,
            'description' => $post->meta_description ?: $post->excerpt,
            'keywords' => $post->meta_keywords ?: (is_array($post->tags) ? implode(', ', $post->tags) : $post->tags),
            'image' => $post->cover_image,
        ];
        
        $seoImage = $post->coverImageUrl;

        return $this->noCache('Template::blog.detail', compact('post', 'pageTitle', 'relatedPosts', 'seoContents', 'seoImage'));
    }

    public function byCategory($category)
    {
        $request = new Request(['category' => $category]);
        return $this->index($request);
    }

    public function byTag($tag)
    {
        $request = new Request(['tag' => $tag]);
        return $this->index($request);
    }
}
