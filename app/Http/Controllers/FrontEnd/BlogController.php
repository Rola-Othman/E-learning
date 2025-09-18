<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\BlogComment;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    function index(Request $request): View
    {
        // to apply search in blog details 
        $blogs = Blog::where('status', 1)
            ->when($request->filled('category'), function ($query) use ($request) {
                $slug = $request->category;
                $query->whereHas('category', function ($q) use ($slug) {
                    $q->where('slug', $slug);
                });
            })
            ->when($request->has('search') && $request->filled('search'), function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                ->orWhere('description', 'like', '%' . $request->search . '%');
            })->paginate(20);

        return view('frontend.pages.blog', compact('blogs'));
    }

    function show(string $slug): View
    {
        $blog = Blog::with(['category', 'author', 'comments'])->where('slug', $slug)->where('status', 1)->firstOrFail();
        $recentBlogs = Blog::where('status', 1)->where('slug', '!=', $slug)->latest()->take(3)->get();
        $blogCategories = BlogCategory::withCount('blogs')->where('status', 1)->get();
        return view('frontend.pages.blog-details', compact('blog', 'recentBlogs', 'blogCategories'));
    }

    function storeComment(Request $request, string $id) : RedirectResponse {
        $request->validate([
            'comment' => ['required', 'string', 'max:500']
        ]);
        $blog = Blog::findOrFail($id);

        $blog->comments()->create([
            'comment' => $request->comment,
            'user_id' => user()->id,
        ]);

        return redirect()->back()->with('success', 'Added Comment Successfully');
    }
}
