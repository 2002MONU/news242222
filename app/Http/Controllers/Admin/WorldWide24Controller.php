<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\WorldWide24;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class WorldWide24Controller extends Controller
{
    public function index()
    {
        $items = WorldWide24::orderBy('id', 'desc')->paginate(15);
        return view('admin.world-wide24.index', compact('items'));
    }

    public function create()
    {
        return view('admin.world-wide24.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|unique:world_wide24s,slug',
            'image' => 'required|image|max:5120',
            'date' => 'required|string|max:255',
            'desciption' => 'nullable|string',
            'status' => 'nullable|in:0,1',
            'priority' => 'nullable|string|max:50',
        ]);

        if (empty($data['slug'])) {
            $data['slug'] = $this->generateUniqueSlug($data['name']);
        }

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('world_wide24', 'public');
        }

        WorldWide24::create($data);
        return redirect()->route('world-wide24s.index')->with('success', 'WorldWide24 created successfully.');
    }

    public function show($id)
    {
        $item = WorldWide24::findOrFail($id);
        return view('admin.world-wide24.show', compact('item'));
    }

    public function edit($id)
    {
        $item = WorldWide24::findOrFail($id);
        return view('admin.world-wide24.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $item = WorldWide24::findOrFail($id);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|unique:world_wide24s,slug,' . $item->id,
            'image' => 'nullable|image|max:5120',
            'date' => 'required|string|max:255',
            'desciption' => 'nullable|string',
            'status' => 'nullable|in:0,1',
            'priority' => 'nullable|string|max:50',
        ]);

        if (empty($data['slug'])) {
            $data['slug'] = $this->generateUniqueSlug($data['name'], $item->id);
        }

        if ($request->hasFile('image')) {
            if ($item->image && Storage::disk('public')->exists($item->image)) {
                Storage::disk('public')->delete($item->image);
            }
            $data['image'] = $request->file('image')->store('world_wide24', 'public');
        }

        $item->update($data);
        return redirect()->route('world-wide24s.index')->with('success', 'WorldWide24 updated successfully.');
    }

    public function destroy($id)
    {
        $item = WorldWide24::findOrFail($id);
        if ($item->image && Storage::disk('public')->exists($item->image)) {
            Storage::disk('public')->delete($item->image);
        }
        $item->delete();
        return redirect()->route('world-wide24s.index')->with('success', 'WorldWide24 deleted successfully.');
    }

    private function generateUniqueSlug($name, $ignoreId = null)
    {
        $base = Str::slug($name);
        $slug = $base;
        $i = 1;
        while (WorldWide24::where('slug', $slug)->when($ignoreId, function ($q) use ($ignoreId) {
            return $q->where('id', '!=', $ignoreId);
        })->exists()) {
            $slug = $base . '-' . $i++;
        }
        return $slug;
    }
}
