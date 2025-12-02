<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\HealthNew;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class HealthNewsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $items = HealthNew::orderBy('id', 'desc')->paginate(15);
        return view('admin.health-news.index', compact('items'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.health-news.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'by' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:5120',
            'status' => 'nullable|in:0,1',
            'priority' => 'nullable|string|max:50',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('health_news', 'public');
        }

        HealthNew::create($data);

        return redirect()->route('health-news.index')->with('success', 'Health news created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $item = HealthNew::findOrFail($id);
        return view('admin.health-news.show', compact('item'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $item = HealthNew::findOrFail($id);
        return view('admin.health-news.edit', compact('item'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $item = HealthNew::findOrFail($id);

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'by' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:5120',
            'status' => 'nullable|in:0,1',
            'priority' => 'nullable|string|max:50',
        ]);

        if ($request->hasFile('image')) {
            if ($item->image && Storage::disk('public')->exists($item->image)) {
                Storage::disk('public')->delete($item->image);
            }
            $data['image'] = $request->file('image')->store('health_news', 'public');
        }

        $item->update($data);

        return redirect()->route('health-news.index')->with('success', 'Health news updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $item = HealthNew::findOrFail($id);
        if ($item->image && Storage::disk('public')->exists($item->image)) {
            Storage::disk('public')->delete($item->image);
        }
        $item->delete();
        return redirect()->route('health-news.index')->with('success', 'Health news deleted successfully.');
    }
}
