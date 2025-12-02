<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\GrandSport;
use Illuminate\Support\Str;

class GrandSportsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $items = GrandSport::orderBy('id', 'desc')->paginate(15);
        return view('admin.grand-sports.index', compact('items'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.grand-sports.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|unique:grand_sports,slug',
            'heading' => 'nullable|string|max:255',
            'by' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'status' => 'nullable|in:0,1',
            'priority' => 'nullable|string|max:50',
        ]);

        if (empty($data['slug'])) {
            $data['slug'] = $this->generateUniqueSlug($data['title']);
        }

        // Handle image upload
        if ($request->hasFile('image')) {
            $data['image'] = GrandSport::uploadImage($request->file('image'));
        }

        GrandSport::create($data);

        return redirect()->route('grand-sports.index')->with('success', 'Grand sport created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $item = GrandSport::findOrFail($id);
        return view('admin.grand-sports.show', compact('item'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $item = GrandSport::findOrFail($id);
        return view('admin.grand-sports.edit', compact('item'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $item = GrandSport::findOrFail($id);

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|unique:grand_sports,slug,' . $item->id,
            'heading' => 'nullable|string|max:255',
            'by' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'status' => 'nullable|in:0,1',
            'priority' => 'nullable|string|max:50',
        ]);

        if (empty($data['slug'])) {
            $data['slug'] = $this->generateUniqueSlug($data['title'], $item->id);
        }

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            $item->deleteImage();
            
            // Upload new image
            $data['image'] = GrandSport::uploadImage($request->file('image'));
        }

        $item->update($data);

        return redirect()->route('grand-sports.index')->with('success', 'Grand sport updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $item = GrandSport::findOrFail($id);
        
        // Delete associated image file
        $item->deleteImage();
        
        $item->delete();
        return redirect()->route('grand-sports.index')->with('success', 'Grand sport deleted successfully.');
    }

    /**
     * Generate a unique slug for the given title.
     */
    private function generateUniqueSlug($title, $ignoreId = null)
    {
        $base = Str::slug($title);
        $slug = $base;
        $i = 1;
        while (GrandSport::where('slug', $slug)->when($ignoreId, function ($q) use ($ignoreId) {
            return $q->where('id', '!=', $ignoreId);
        })->exists()) {
            $slug = $base . '-' . $i++;
        }
        return $slug;
    }
}
