<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Travel;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class TravelController extends Controller
{
    public function index()
    {
        $items = Travel::orderBy('id', 'desc')->paginate(15);
        return view('admin.travel.index', compact('items'));
    }

    public function create()
    {
        return view('admin.travel.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'heading' => 'nullable|string|max:255',
            'slug' => 'nullable|string|unique:travels,slug',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:5120',
            'status' => 'nullable|in:0,1',
            'priority' => 'nullable|string|max:50',
        ]);

        if (empty($data['slug'])) {
            $data['slug'] = $this->generateUniqueSlug($data['title']);
        }

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('travel', 'public');
        }

        Travel::create($data);

        return redirect()->route('travel.index')->with('success', 'Travel created successfully.');
    }

    public function show($id)
    {
        $item = Travel::findOrFail($id);
        return view('admin.travel.show', compact('item'));
    }

    public function edit($id)
    {
        $item = Travel::findOrFail($id);
        return view('admin.travel.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $item = Travel::findOrFail($id);

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'heading' => 'nullable|string|max:255',
            'slug' => 'nullable|string|unique:travels,slug,' . $item->id,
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
            $data['image'] = $request->file('image')->store('travel', 'public');
        }

        $item->update($data);

        return redirect()->route('travel.index')->with('success', 'Travel updated successfully.');
    }

    public function destroy($id)
    {
        $item = Travel::findOrFail($id);
        if ($item->image && Storage::disk('public')->exists($item->image)) {
            Storage::disk('public')->delete($item->image);
        }
        $item->delete();
        return redirect()->route('travel.index')->with('success', 'Travel deleted successfully.');
    }

    private function generateUniqueSlug($title, $ignoreId = null)
    {
        $base = Str::slug($title);
        $slug = $base;
        $i = 1;
        while (Travel::where('slug', $slug)->when($ignoreId, function ($q) use ($ignoreId) {
            return $q->where('id', '!=', $ignoreId);
        })->exists()) {
            $slug = $base . '-' . $i++;
        }
        return $slug;
    }
}

