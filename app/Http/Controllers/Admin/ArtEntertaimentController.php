<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ArtEntertaiment;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ArtEntertaimentController extends Controller
{
    public function index()
    {
        $items = ArtEntertaiment::orderBy('id', 'desc')->paginate(15);
        return view('admin.art-entertaiments.index', compact('items'));
    }

    public function create()
    {
        return view('admin.art-entertaiments.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'heading' => 'nullable|string|max:255',
            'slug' => 'nullable|string|unique:art_entertaiments,slug',
            'by' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:5120',
            'status' => 'nullable|in:0,1',
            'priority' => 'nullable|string|max:50',
        ]);

        if (empty($data['slug'])) {
            $data['slug'] = $this->generateUniqueSlug($data['title']);
        }

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('art_entertaiments', 'public');
        }

        ArtEntertaiment::create($data);

        return redirect()->route('art-entertaiments.index')->with('success', 'Art Entertaiment created successfully.');
    }

    public function show($id)
    {
        $item = ArtEntertaiment::findOrFail($id);
        return view('admin.art-entertaiments.show', compact('item'));
    }

    public function edit($id)
    {
        $item = ArtEntertaiment::findOrFail($id);
        return view('admin.art-entertaiments.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $item = ArtEntertaiment::findOrFail($id);

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'heading' => 'nullable|string|max:255',
            'slug' => 'nullable|string|unique:art_entertaiments,slug,' . $item->id,
            'by' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:5120',
            'status' => 'nullable|in:0,1',
            'priority' => 'nullable|string|max:50',
        ]);

        if (empty($data['slug'])) {
            $data['slug'] = $this->generateUniqueSlug($data['title'], $item->id);
        }

        if ($request->hasFile('image')) {
            if ($item->image && Storage::disk('public')->exists($item->image)) {
                Storage::disk('public')->delete($item->image);
            }
            $data['image'] = $request->file('image')->store('art_entertaiments', 'public');
        }

        $item->update($data);

        return redirect()->route('art-entertaiments.index')->with('success', 'Art Entertaiment updated successfully.');
    }

    public function destroy($id)
    {
        $item = ArtEntertaiment::findOrFail($id);
        if ($item->image && Storage::disk('public')->exists($item->image)) {
            Storage::disk('public')->delete($item->image);
        }
        $item->delete();
        return redirect()->route('art-entertaiments.index')->with('success', 'Art Entertaiment deleted successfully.');
    }

    private function generateUniqueSlug($title, $ignoreId = null)
    {
        $base = Str::slug($title);
        $slug = $base;
        $i = 1;
        while (ArtEntertaiment::where('slug', $slug)->when($ignoreId, function ($q) use ($ignoreId) {
            return $q->where('id', '!=', $ignoreId);
        })->exists()) {
            $slug = $base . '-' . $i++;
        }
        return $slug;
    }
}
