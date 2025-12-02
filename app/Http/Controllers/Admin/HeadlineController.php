<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Headline;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class HeadlineController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $headlines = Headline::all();
        return view('admin.headline.index', compact('headlines'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.headline.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'heading' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:headlines,slug',
            'title_description' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image',
            'status' => 'required|boolean',
            'priority' => 'required|string|max:50|unique:headlines,priority',
        ]);

        $data = $request->only(['heading','title','slug','title_description','description','status','priority']);
        // auto-generate slug from title if not provided
        if (empty($data['slug'])) {
            $data['slug'] = $this->generateUniqueSlug($data['title']);
        }
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('headlines', 'public');
        }
        Headline::create($data);
        return redirect()->route('headlines.index')->with('success', 'Headline created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $headline = Headline::findOrFail($id);
        return view('admin.headline.show', compact('headline'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $headline = Headline::findOrFail($id);
        return view('admin.headline.edit', compact('headline'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $headline = Headline::findOrFail($id);
        $request->validate([
            'heading' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:headlines,slug,' . $id,
            'title_description' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image',
            'status' => 'required|boolean',
            'priority' => 'required|string|max:50|unique:headlines,priority,' . $id,
        ]);

        $data = $request->only(['heading','title','slug','title_description','description','status','priority']);
        // auto-generate slug from title if not provided
        if (empty($data['slug'])) {
            $data['slug'] = $this->generateUniqueSlug($data['title'], $id);
        }
        if ($request->hasFile('image')) {
            if (! empty($headline->image) && Storage::disk('public')->exists($headline->image)) {
                Storage::disk('public')->delete($headline->image);
            }
            $data['image'] = $request->file('image')->store('headlines', 'public');
        }

        $headline->update($data);
        return redirect()->route('headlines.index')->with('success', 'Headline updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $headline = Headline::findOrFail($id);
        if (! empty($headline->image) && Storage::disk('public')->exists($headline->image)) {
            Storage::disk('public')->delete($headline->image);
        }
        $headline->delete();
        return redirect()->route('headlines.index')->with('success', 'Headline deleted successfully.');
    }

    /**
     * Generate a unique slug for headlines from a title.
     */
    private function generateUniqueSlug(string $title, $ignoreId = null): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $i = 1;
        while (Headline::where('slug', $slug)->when($ignoreId, function ($q) use ($ignoreId) { return $q->where('id', '!=', $ignoreId); })->exists()) {
            $slug = $base . '-' . $i;
            $i++;
        }
        return $slug;
    }
}
