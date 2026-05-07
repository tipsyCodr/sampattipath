<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Inertia\Inertia;

class GalleryController extends Controller
{
    public function index()
    {
        return Inertia::render('Admin/Gallery/Index', [
            'images' => Gallery::orderBy('order')->latest()->get()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image|max:2048',
            'title' => 'nullable|string|max:255'
        ]);

        $path = $request->file('image')->store('gallery', 'public');

        Gallery::create([
            'image' => '/storage/' . $path,
            'title' => $request->title,
            'order' => Gallery::max('order') + 1
        ]);

        return redirect()->back()->with('success', 'Image added to gallery.');
    }
    
    public function update(Request $request, Gallery $gallery)
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
            'order' => 'required|integer',
            'image' => 'nullable|image|max:2048'
        ]);
        
        $data = $request->only(['title', 'order']);
        
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('gallery', 'public');
            $data['image'] = '/storage/' . $path;
        }

        $gallery->update($data);

        return redirect()->back()->with('success', 'Gallery image updated.');
    }

    public function destroy(Gallery $gallery)
    {
        $gallery->delete();
        return redirect()->back()->with('success', 'Image removed from gallery.');
    }
}
