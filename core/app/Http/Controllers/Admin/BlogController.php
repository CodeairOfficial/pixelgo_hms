<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use Illuminate\Http\Request;
use Carbon\Carbon;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $pageTitle = 'Manage Blog Posts & SEO Articles';
        $search = $request->search;
        $category = $request->category;

        $query = BlogPost::latest('published_at');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%$search%")
                  ->orWhere('excerpt', 'like', "%$search%")
                  ->orWhere('category', 'like', "%$search%")
                  ->orWhere('tags', 'like', "%$search%");
            });
        }

        if ($category && $category !== 'all') {
            $query->where('category', $category);
        }

        $posts = $query->paginate(15);
        $totalPosts = BlogPost::count();
        $publishedCount = BlogPost::where('is_published', true)->count();
        $draftCount = BlogPost::where('is_published', false)->count();

        return view('admin.blog.index', compact('pageTitle', 'posts', 'search', 'category', 'totalPosts', 'publishedCount', 'draftCount'));
    }

    public function create()
    {
        $pageTitle = 'Create New Blog Post (Markdown & SEO)';
        $categories = ['SaaS Insights', 'Revenue AI', 'POS & KDS', 'Product Updates', 'Hospitality Tech'];
        return view('admin.blog.create', compact('pageTitle', 'categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content_md' => 'required|string',
            'category' => 'required|string',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'reading_time_minutes' => 'nullable|integer',
        ]);

        $post = new BlogPost();
        $post->title = $request->title;
        $post->slug = $request->slug ? \Illuminate\Support\Str::slug($request->slug) : null; // auto generated if null
        $post->excerpt = $request->excerpt;
        $post->content_md = $request->content_md;
        $post->category = $request->category;
        $post->author_name = $request->author_name ?: 'PixelGo Engineering';
        $post->author_role = $request->author_role ?: 'Hospitality SaaS & AI Architecture Team';
        
        if ($request->hasFile('cover_image')) {
            try {
                $post->cover_image = fileUploader($request->cover_image, getFilePath('blog'), getFileSize('blog'));
            } catch (\Exception $e) {
                $notify[] = ['error', 'Could not upload cover image: ' . $e->getMessage()];
                return back()->withNotify($notify);
            }
        }

        // Tags parsing
        if ($request->tags) {
            $tags = is_array($request->tags) ? $request->tags : explode(',', $request->tags);
            $post->tags = array_map('trim', $tags);
        } else {
            $post->tags = ['SaaS', 'Hospitality', 'PixelGo'];
        }

        // SEO fields
        $post->meta_title = $request->meta_title ?: $request->title;
        $post->meta_description = $request->meta_description ?: ($request->excerpt ?: substr(strip_tags($request->content_md), 0, 160));
        $post->meta_keywords = $request->meta_keywords ?: implode(', ', $post->tags ?? []);
        
        if ($request->reading_time_minutes) {
            $post->reading_time_minutes = $request->reading_time_minutes;
        }

        $post->is_published = $request->has('is_published') ? true : false;
        if ($post->is_published && !$post->published_at) {
            $post->published_at = Carbon::now();
        }

        $post->save();

        $notify[] = ['success', 'Blog post created and Markdown processed successfully!'];
        return redirect()->route('admin.blog.index')->withNotify($notify);
    }

    public function edit($id)
    {
        $post = BlogPost::findOrFail($id);
        $pageTitle = 'Edit Blog Post: ' . $post->title;
        $categories = ['SaaS Insights', 'Revenue AI', 'POS & KDS', 'Product Updates', 'Hospitality Tech'];
        return view('admin.blog.edit', compact('pageTitle', 'post', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content_md' => 'required|string',
            'category' => 'required|string',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
        ]);

        $post = BlogPost::findOrFail($id);
        $post->title = $request->title;
        if ($request->slug) {
            $post->slug = \Illuminate\Support\Str::slug($request->slug);
        }
        $post->excerpt = $request->excerpt;
        $post->content_md = $request->content_md;
        $post->category = $request->category;
        $post->author_name = $request->author_name ?: $post->author_name;
        $post->author_role = $request->author_role ?: $post->author_role;

        if ($request->hasFile('cover_image')) {
            try {
                $old = $post->cover_image;
                $post->cover_image = fileUploader($request->cover_image, getFilePath('blog'), getFileSize('blog'), $old);
            } catch (\Exception $e) {
                $notify[] = ['error', 'Could not upload cover image: ' . $e->getMessage()];
                return back()->withNotify($notify);
            }
        }

        if ($request->tags) {
            $tags = is_array($request->tags) ? $request->tags : explode(',', $request->tags);
            $post->tags = array_map('trim', $tags);
        }

        $post->meta_title = $request->meta_title ?: $request->title;
        $post->meta_description = $request->meta_description ?: ($request->excerpt ?: substr(strip_tags($request->content_md), 0, 160));
        $post->meta_keywords = $request->meta_keywords;
        
        if ($request->reading_time_minutes) {
            $post->reading_time_minutes = $request->reading_time_minutes;
        }

        $wasPublished = $post->is_published;
        $post->is_published = $request->has('is_published') ? true : false;
        if (!$wasPublished && $post->is_published && !$post->published_at) {
            $post->published_at = Carbon::now();
        }

        $post->save();

        $notify[] = ['success', 'Blog post updated and Markdown recompiled successfully!'];
        return back()->withNotify($notify);
    }

    public function toggleStatus($id)
    {
        $post = BlogPost::findOrFail($id);
        $post->is_published = !$post->is_published;
        if ($post->is_published && !$post->published_at) {
            $post->published_at = Carbon::now();
        }
        $post->save();

        $statusText = $post->is_published ? 'published' : 'unpublished';
        $notify[] = ['success', "Blog post status changed to {$statusText} successfully!"];
        return back()->withNotify($notify);
    }

    public function delete($id)
    {
        $post = BlogPost::findOrFail($id);
        if ($post->cover_image) {
            @fileManager()->removeFile(getFilePath('blog') . '/' . $post->cover_image);
        }
        $post->delete();

        $notify[] = ['success', 'Blog post deleted successfully'];
        return redirect()->route('admin.blog.index')->withNotify($notify);
    }
}
