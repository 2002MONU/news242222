<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\WorldNew;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class WorldNewsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $worlds = WorldNew::all();
        return view('admin.world-news.index', compact('worlds'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.world-news.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'heading' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:world_news,slug',
            'description' => 'nullable|string',
            'image' => 'nullable|image',
            'status' => 'nullable|boolean',
            'priority' => 'nullable|string|max:50|unique:world_news,priority',
        ]);

        $data = $request->only(['heading','title','slug','description','status','priority']);
        if (empty($data['slug'])) {
            $data['slug'] = $this->generateUniqueSlug($data['title']);
        }
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('world_news', 'public');
        }

        WorldNew::create($data);
        return redirect()->route('world-news.index')->with('success', 'World news created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $world = WorldNew::findOrFail($id);
        return view('admin.world-news.show', compact('world'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $world = WorldNew::findOrFail($id);
        return view('admin.world-news.edit', compact('world'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $world = WorldNew::findOrFail($id);
        $request->validate([
            'heading' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:world_news,slug,' . $id,
            'description' => 'nullable|string',
            'image' => 'nullable|image',
            'status' => 'nullable|boolean',
            'priority' => 'nullable|string|max:50|unique:world_news,priority,' . $id,
        ]);

        $data = $request->only(['heading','title','slug','description','status','priority']);
        if (empty($data['slug'])) {
            $data['slug'] = $this->generateUniqueSlug($data['title'], $id);
        }
        if ($request->hasFile('image')) {
            if (! empty($world->image) && Storage::disk('public')->exists($world->image)) {
                Storage::disk('public')->delete($world->image);
            }
            $data['image'] = $request->file('image')->store('world_news', 'public');
        }

        $world->update($data);
        return redirect()->route('world-news.index')->with('success', 'World news updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $world = WorldNew::findOrFail($id);
        if (! empty($world->image) && Storage::disk('public')->exists($world->image)) {
            Storage::disk('public')->delete($world->image);
        }
        $world->delete();
        return redirect()->route('world-news.index')->with('success', 'World news deleted successfully.');
    }

    /**
     * Generate a unique slug for world news from a title.
     */
    private function generateUniqueSlug(string $title, $ignoreId = null): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $i = 1;
        while (WorldNew::where('slug', $slug)->when($ignoreId, function ($q) use ($ignoreId) { return $q->where('id', '!=', $ignoreId); })->exists()) {
            $slug = $base . '-' . $i;
            $i++;
        }
        return $slug;
    }


}

