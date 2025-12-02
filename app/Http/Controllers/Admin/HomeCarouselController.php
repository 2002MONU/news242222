<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\HomeCarousel;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class HomeCarouselController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $items = HomeCarousel::orderBy('id', 'desc')->paginate(15);
        return view('admin.home-carousels.index', compact('items'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.home-carousels.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|unique:home_carousels,slug',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:5120',
            'status' => 'nullable|in:0,1',
            'priority' => 'nullable|string|max:50',
        ]);

        if (empty($data['slug'])) {
            $data['slug'] = $this->generateUniqueSlug($data['title']);
        }

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('home_carousels', 'public');
        }

        HomeCarousel::create($data);

        return redirect()->route('home-carousels.index')->with('success', 'Carousel added successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $item = HomeCarousel::findOrFail($id);
        return view('admin.home-carousels.show', compact('item'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $item = HomeCarousel::findOrFail($id);
        return view('admin.home-carousels.edit', compact('item'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $item = HomeCarousel::findOrFail($id);

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|unique:home_carousels,slug,' . $item->id,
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
            $data['image'] = $request->file('image')->store('home_carousels', 'public');
        }

        $item->update($data);

        return redirect()->route('home-carousels.index')->with('success', 'Carousel updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $item = HomeCarousel::findOrFail($id);
        if ($item->image && Storage::disk('public')->exists($item->image)) {
            Storage::disk('public')->delete($item->image);
        }
        $item->delete();
        return redirect()->route('home-carousels.index')->with('success', 'Carousel deleted successfully.');
    }

    private function generateUniqueSlug($title, $ignoreId = null)
    {
        $base = Str::slug($title);
        $slug = $base;
        $i = 1;
        while (HomeCarousel::where('slug', $slug)->when($ignoreId, function ($q) use ($ignoreId) {
            return $q->where('id','!=',$ignoreId);
        })->exists()) {
            $slug = $base.'-'.$i++;
        }
        return $slug;
    }
}
