<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;

class BlogCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $blogCategories = BlogCategory::where('status', 1)->paginate(20);
        return view('admin.blog.category.index', compact('blogCategories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin.blog.category.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:blog_categories,name'],
            'status' => ['nullable', 'boolean'],
        ]);

        $blogCategory = new BlogCategory();
        $blogCategory->name = $request->name;
        $blogCategory->slug =  Str::slug($request->name);
        $blogCategory->status =  $request->status ?? 0;
        $blogCategory->save();

        return redirect()->route('admin.blog-categories.index')->with('success', 'Created Successfully');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(BlogCategory $blog_category): View
    {
        return view('admin.blog.category.edit', compact('blog_category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, BlogCategory $blog_category): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255','unique:blog_categories,name,' . $blog_category->id],
            'status' => ['nullable', 'boolean'],
        ]);

        $blogCategory = $blog_category;
        $blogCategory->name = $request->name;
        $blogCategory->slug =  Str::slug($request->name);
        $blogCategory->status =  $request->status ?? 0;
        $blogCategory->save();

        return redirect()->route('admin.blog-categories.index')->with('success', 'Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(BlogCategory $blog_category)
    {
        try {
            $blog_category->delete();
            notyf()->success('Deleted Successfully');
            return response(['message' => 'Deleted Successfully'], 200);
        } catch (Exception $e) {
            logger("Blog Categories Error >> " . $e);
            return response(['message' => 'Something went wrong'], 500);
        }
    }
}
