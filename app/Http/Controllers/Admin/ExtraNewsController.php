<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ExtraNews;
use App\Models\Navbar;
use App\Models\NavbarCategory;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ExtraNewsController extends Controller
{
    public function index()
    {
        $items = ExtraNews::orderBy('id', 'desc')->paginate(15);
        return view('admin.extra-news.index', compact('items'));
    }

    public function create()
    {
        $navbars = Navbar::orderBy('name')->get();
        $categories = NavbarCategory::orderBy('name')->get();
        return view('admin.extra-news.create', compact('navbars', 'categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'navbar_id' => 'required|integer|exists:navbars,id',
            'navbar_sub_id' => 'nullable|integer',
            'title' => 'required|string|max:255',
            'heading' => 'nullable|string|max:255',
            'slug' => 'nullable|string|unique:extra_news,slug',
            'by' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:5120',
            'status' => 'nullable|in:0,1',
            'priority' => 'nullable|string|max:50',
        ]);

        if (empty($data['slug'])) {
            $data['slug'] = $this->generateUniqueSlug($data['title']);
        }

        // navbar_sub_id is optional; DB column is non-nullable in migration, set to 0 if not provided
        $data['navbar_sub_id'] = $data['navbar_sub_id'] ?? 0;

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('extra_news', 'public');
        }

        ExtraNews::create($data);

        return redirect()->route('extra-news.index')->with('success', 'Extra News created successfully.');
    }

    public function show($id)
    {
        $item = ExtraNews::findOrFail($id);
        return view('admin.extra-news.show', compact('item'));
    }

    public function edit($id)
    {
        $item = ExtraNews::findOrFail($id);
        $navbars = Navbar::orderBy('name')->get();
        $categories = NavbarCategory::where('navbar_id', $item->navbar_id)->orderBy('name')->get();
        return view('admin.extra-news.edit', compact('item', 'navbars', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $item = ExtraNews::findOrFail($id);

        $data = $request->validate([
            'navbar_id' => 'required|integer|exists:navbars,id',
            'navbar_sub_id' => 'nullable|integer',
            'title' => 'required|string|max:255',
            'heading' => 'nullable|string|max:255',
            'slug' => 'nullable|string|unique:extra_news,slug,' . $item->id,
            'by' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:5120',
            'status' => 'nullable|in:0,1',
            'priority' => 'nullable|string|max:50',
        ]);

        if (empty($data['slug'])) {
            $data['slug'] = $this->generateUniqueSlug($data['title'], $item->id);
        }

        $data['navbar_sub_id'] = $data['navbar_sub_id'] ?? 0;

        if ($request->hasFile('image')) {
            if ($item->image && Storage::disk('public')->exists($item->image)) {
                Storage::disk('public')->delete($item->image);
            }
            $data['image'] = $request->file('image')->store('extra_news', 'public');
        }

        $item->update($data);

        return redirect()->route('extra-news.index')->with('success', 'Extra News updated successfully.');
    }

    public function destroy($id)
    {
        $item = ExtraNews::findOrFail($id);
        if ($item->image && Storage::disk('public')->exists($item->image)) {
            Storage::disk('public')->delete($item->image);
        }
        $item->delete();
        return redirect()->route('extra-news.index')->with('success', 'Extra News deleted successfully.');
    }

    private function generateUniqueSlug($title, $ignoreId = null)
    {
        $base = Str::slug($title);
        $slug = $base;
        $i = 1;
        while (ExtraNews::where('slug', $slug)->when($ignoreId, function ($q) use ($ignoreId) {
            return $q->where('id', '!=', $ignoreId);
        })->exists()) {
            $slug = $base . '-' . $i++;
        }
        return $slug;
    }
}

