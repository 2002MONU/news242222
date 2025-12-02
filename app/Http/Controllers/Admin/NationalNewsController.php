<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\NationalNew;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class NationalNewsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $nationals = NationalNew::all();
        return view('admin.national-news.index', compact('nationals'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.national-news.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'heading' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:national_news,slug',
            'description' => 'nullable|string',
            'image' => 'nullable|image',
            'status' => 'nullable|boolean',
            'priority' => 'nullable|string|max:50|unique:national_news,priority',
        ]);

        $data = $request->only(['heading','title','slug','description','status','priority']);
        if (empty($data['slug'])) {
            $data['slug'] = $this->generateUniqueSlug($data['title']);
        }
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('national_news', 'public');
        }

        NationalNew::create($data);
        return redirect()->route('national-news.index')->with('success', 'National news created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $national = NationalNew::findOrFail($id);
        return view('admin.national-news.show', compact('national'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $national = NationalNew::findOrFail($id);
        return view('admin.national-news.edit', compact('national'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $national = NationalNew::findOrFail($id);
        $request->validate([
            'heading' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:national_news,slug,' . $id,
            'description' => 'nullable|string',
            'image' => 'nullable|image',
            'status' => 'nullable|boolean',
            'priority' => 'nullable|string|max:50|unique:national_news,priority,' . $id,
        ]);

        $data = $request->only(['heading','title','slug','description','status','priority']);
        if (empty($data['slug'])) {
            $data['slug'] = $this->generateUniqueSlug($data['title'], $id);
        }
        if ($request->hasFile('image')) {
            if (! empty($national->image) && Storage::disk('public')->exists($national->image)) {
                Storage::disk('public')->delete($national->image);
            }
            $data['image'] = $request->file('image')->store('national_news', 'public');
        }

        $national->update($data);
        return redirect()->route('national-news.index')->with('success', 'National news updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $national = NationalNew::findOrFail($id);
        if (! empty($national->image) && Storage::disk('public')->exists($national->image)) {
            Storage::disk('public')->delete($national->image);
        }
        $national->delete();
        return redirect()->route('national-news.index')->with('success', 'National news deleted successfully.');
    }
    /**
     * Generate a unique slug for national news from a title.
     */
    private function generateUniqueSlug(string $title, $ignoreId = null): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $i = 1;
        while (NationalNew::where('slug', $slug)->when($ignoreId, function ($q) use ($ignoreId) { return $q->where('id', '!=', $ignoreId); })->exists()) {
            $slug = $base . '-' . $i;
            $i++;
        }
        return $slug;
    }

}
