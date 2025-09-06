<?php

namespace App\Http\Controllers;

use App\Models\Blog; // Correctly import the Blog model
use Illuminate\Http\Request;

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $blogs = Blog::latest()->get();
        return view('blogs.index', compact('blogs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('blogs.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $imageName = null;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $imageName = time() . '.' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
            $file->move(public_path('uploads'), $imageName);
        }

        Blog::create([
            'title' => $request->title,
            'content' => $request->content,
            'image' => $imageName,
        ]);

        return redirect()->route('blogs.index')->with('success', 'Blog created successfully.');
    }
    
    /**
     * Display the specified resource.
     */
    public function show(Blog $blog)
    {
        // This method can be used to show a single blog post.
        return view('blogs.show', compact('blog'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Blog $blog)
    {
        return view('blogs.edit', compact('blog'));
    }

    /**
     * Update the specified resource in storage.
     */
    /**
 * Update the specified resource in storage.
 */
public function update(Request $request, Blog $blog)
{
    $request->validate([
        'title' => 'required|string|max:255',
        'content' => 'required|string',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
    ]);

    $imageName = $blog->image; // Keep existing image if no new one is uploaded
    if ($request->hasFile('image')) {
        // Delete the old image if it exists
        if ($imageName && file_exists(public_path('uploads/' . $imageName))) {
            unlink(public_path('uploads/' . $imageName));
        }

        // Corrected lines
        $file = $request->file('image');
        $imageName = time() . '.' . $file->extension();
        $file->move(public_path('uploads'), $imageName);
    }

    $blog->update([
        'title' => $request->title,
        'content' => $request->content,
        'image' => $imageName,
    ]);

    return redirect()->route('blogs.index')->with('success', 'Blog updated successfully.');
}
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Blog $blog)
    {
        // Delete the associated image file from the public directory
        if ($blog->image && file_exists(public_path('uploads/' . $blog->image))) {
            unlink(public_path('uploads/' . $blog->image));
        }

        // Delete the blog record from the database
        $blog->delete();

        return redirect()->route('blogs.index')->with('success', 'Blog deleted successfully.');
    }
}