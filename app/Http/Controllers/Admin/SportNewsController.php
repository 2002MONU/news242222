<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SportNews;
use Illuminate\Support\Str;

class SportNewsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $items = SportNews::orderBy('id', 'desc')->paginate(15);
        return view('admin.sport-news.index', compact('items'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.sport-news.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|unique:sport_news,slug',
            'by' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'status' => 'nullable|in:0,1',
            'priority' => 'nullable|string|max:50',
        ]);

        if (empty($data['slug'])) {
            $data['slug'] = $this->generateUniqueSlug($data['title']);
        }

        SportNews::create($data);

        return redirect()->route('sport-news.index')->with('success', 'Sport news created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $item = SportNews::findOrFail($id);
        return view('admin.sport-news.show', compact('item'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $item = SportNews::findOrFail($id);
        return view('admin.sport-news.edit', compact('item'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $item = SportNews::findOrFail($id);

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|unique:sport_news,slug,' . $item->id,
            'by' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'status' => 'nullable|in:0,1',
            'priority' => 'nullable|string|max:50',
        ]);

        if (empty($data['slug'])) {
            $data['slug'] = $this->generateUniqueSlug($data['title'], $item->id);
        }

        $item->update($data);

        return redirect()->route('sport-news.index')->with('success', 'Sport news updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $item = SportNews::findOrFail($id);
        $item->delete();
        return redirect()->route('sport-news.index')->with('success', 'Sport news deleted successfully.');
    }

    /**
     * Generate a unique slug for the given title.
     */
    private function generateUniqueSlug($title, $ignoreId = null)
    {
        $base = Str::slug($title);
        $slug = $base;
        $i = 1;
        while (SportNews::where('slug', $slug)->when($ignoreId, function ($q) use ($ignoreId) {
            return $q->where('id', '!=', $ignoreId);
        })->exists()) {
            $slug = $base . '-' . $i++;
        }
        return $slug;
    }

}

