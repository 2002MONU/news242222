<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ReThinking;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ReThinkingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $items = ReThinking::orderBy('id', 'desc')->paginate(15);
        return view('admin.re-thinking.index', compact('items'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.re-thinking.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|unique:re_thinkings,slug',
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
            $data['image'] = $request->file('image')->store('re_thinkings', 'public');
        }

        ReThinking::create($data);
        return redirect()->route('re-thinking.index')->with('success', 'ReThinking created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $item = ReThinking::findOrFail($id);
        return view('admin.re-thinking.show', compact('item'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $item = ReThinking::findOrFail($id);
        return view('admin.re-thinking.edit', compact('item'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $item = ReThinking::findOrFail($id);

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|unique:re_thinkings,slug,' . $item->id,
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
            $data['image'] = $request->file('image')->store('re_thinkings', 'public');
        }

        $item->update($data);
        return redirect()->route('re-thinking.index')->with('success', 'ReThinking updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $item = ReThinking::findOrFail($id);
        if ($item->image && Storage::disk('public')->exists($item->image)) {
            Storage::disk('public')->delete($item->image);
        }
        $item->delete();
        return redirect()->route('re-thinking.index')->with('success', 'ReThinking deleted successfully.');
    }

    private function generateUniqueSlug($title, $ignoreId = null)
    {
        $base = Str::slug($title);
        $slug = $base;
        $i = 1;
        while (ReThinking::where('slug', $slug)->when($ignoreId, function ($q) use ($ignoreId) {
            return $q->where('id', '!=', $ignoreId);
        })->exists()) {
            $slug = $base . '-' . $i++;
        }
        return $slug;
    }
}
