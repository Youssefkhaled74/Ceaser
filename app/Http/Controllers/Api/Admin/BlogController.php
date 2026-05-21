<?php

namespace App\Http\Controllers\Api\Admin;

use Exception;
use App\Models\Blog;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\API\BlogResource;
use App\Traits\ApiResponse;

class BlogController extends Controller
{
    use ApiResponse;
public function index(Request $request)
{
    try {
        $limit = $request->limit ?? 10;
        $blogs = Blog::get();
        // $blogs = $limit !== 'all' ? $blogQuery->limit((int) $limit)->get() : $blogQuery->get();

        $mostViewedBlogs = Blog::inRandomOrder()->limit(3)->get();

        foreach ($blogs as $blog) {
            $related_blogs = Blog::where('id', '!=', $blog->id)->inRandomOrder()->limit(5)->get();
            $blog->related_blogs = $related_blogs->isEmpty() ? [] : BlogResource::collection($related_blogs);
        }

        $result = [
            'blogs' => BlogResource::collection($blogs),
            'most_view' => BlogResource::collection($mostViewedBlogs),
        ];

        return $this->successResponse(200, __('words.blogs_return_successfully'), $result);
    } catch (Exception $e) {
        return $this->errorResponse(500, __('words.an_error_occurred') . ': ' . $e->getMessage());
    }
}


 public function show($id)
{
    try {
        $blog = Blog::find($id);

        if (!$blog) {
            return $this->errorResponse(404, __('words.blog_not_found'));
        }

        // Get random related blogs
        $related_blogs = Blog::where('id', '!=', $id)->inRandomOrder()->limit(5)->get();

        // Get the most viewed blogs (excluding the current blog and related blogs)
        $most_view = Blog::whereNotIn('id', $related_blogs->pluck('id'))
                         ->where('id', '!=', $id)
                         ->inRandomOrder()
                         ->limit(5)
                         ->get();

        // Add related blogs and most viewed blogs to the blog
        $blog->related_blogs = BlogResource::collection($related_blogs);
        $blog->most_view = BlogResource::collection($most_view);

        $result = [
            'blogs' => BlogResource::make($blog),
        ];

        return $this->successResponse(200, __('words.blog_return_successfully'), $result);
    } catch (Exception $e) {
        return $this->errorResponse(500, __('words.an_error_occurred') . ': ' . $e->getMessage());
    }
}

}
