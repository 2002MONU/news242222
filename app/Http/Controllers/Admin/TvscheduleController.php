<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TvSchedule;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class TvScheduleController extends Controller
{
    public function index()
    {
        $items = TvSchedule::orderBy('id', 'desc')->paginate(15);
        return view('admin.tv-schedules.index', compact('items'));
    }

    public function create()
    {
        return view('admin.tv-schedules.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|unique:tv_schedules,slug',
            'link' => 'nullable|string|max:255',
            'time' => 'nullable|string|max:50',
            'date' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:5120',
            'status' => 'nullable|in:0,1',
            'priority' => 'nullable|string|max:50',
        ]);

        if (empty($data['slug'])) {
            $data['slug'] = $this->generateUniqueSlug($data['title']);
        }

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('tv_schedules', 'public');
        }

        TvSchedule::create($data);

        return redirect()->route('tv-schedules.index')->with('success', 'TV Schedule created successfully.');
    }

    public function show($id)
    {
        $item = TvSchedule::findOrFail($id);
        return view('admin.tv-schedules.show', compact('item'));
    }

    public function edit($id)
    {
        $item = TvSchedule::findOrFail($id);
        return view('admin.tv-schedules.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $item = TvSchedule::findOrFail($id);

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|unique:tv_schedules,slug,' . $item->id,
            'link' => 'nullable|string|max:255',
            'time' => 'nullable|string|max:50',
            'date' => 'nullable|string|max:50',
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
            $data['image'] = $request->file('image')->store('tv_schedules', 'public');
        }

        $item->update($data);

        return redirect()->route('tv-schedules.index')->with('success', 'TV Schedule updated successfully.');
    }

    public function destroy($id)
    {
        $item = TvSchedule::findOrFail($id);
        if ($item->image && Storage::disk('public')->exists($item->image)) {
            Storage::disk('public')->delete($item->image);
        }
        $item->delete();
        return redirect()->route('tv-schedules.index')->with('success', 'TV Schedule deleted successfully.');
    }

    private function generateUniqueSlug($title, $ignoreId = null)
    {
        $base = Str::slug($title);
        $slug = $base;
        $i = 1;
        while (TvSchedule::where('slug', $slug)->when($ignoreId, function ($q) use ($ignoreId) {
            return $q->where('id', '!=', $ignoreId);
        })->exists()) {
            $slug = $base . '-' . $i++;
        }
        return $slug;
    }
}
