<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\HomeGallery;

class HomeGalleryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $items = HomeGallery::orderBy('id', 'desc')->paginate(15);
        return view('admin.home-galleries.index', compact('items'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.home-galleries.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'link' => 'nullable|url|max:1000',
            'status' => 'nullable|in:0,1',
            'priority' => 'nullable|string|max:50',
        ]);

        HomeGallery::create($data);
        return redirect()->route('home-galleries.index')->with('success', 'Home gallery created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $item = HomeGallery::findOrFail($id);
        return view('admin.home-galleries.show', compact('item'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $item = HomeGallery::findOrFail($id);
        return view('admin.home-galleries.edit', compact('item'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $item = HomeGallery::findOrFail($id);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'link' => 'nullable|url|max:1000',
            'status' => 'nullable|in:0,1',
            'priority' => 'nullable|string|max:50',
        ]);

        $item->update($data);
        return redirect()->route('home-galleries.index')->with('success', 'Home gallery updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $item = HomeGallery::findOrFail($id);
        $item->delete();
        return redirect()->route('home-galleries.index')->with('success', 'Home gallery deleted successfully.');
    }
}
