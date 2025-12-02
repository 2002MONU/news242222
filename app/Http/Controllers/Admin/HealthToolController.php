<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\HealthTool;
use Illuminate\Support\Facades\Storage;

class HealthToolController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $items = HealthTool::orderBy('order')->orderBy('id', 'desc')->paginate(15);
        return view('admin.health-tools.index', compact('items'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.health-tools.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'image' => 'nullable|image|max:5120',
            'links' => 'nullable|array',
            'links.*.name' => 'nullable|string|max:255',
            'links.*.url' => 'nullable|string|url',
            'order' => 'nullable|integer|min:0',
            'status' => 'nullable|in:0,1',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('health_tools', 'public');
        }

        // Process links if provided
        if ($request->has('links') && is_array($request->links)) {
            $links = [];
            foreach ($request->links as $link) {
                if (!empty($link['name']) && !empty($link['url'])) {
                    $links[] = [
                        'name' => $link['name'],
                        'url' => $link['url']
                    ];
                }
            }
            $data['links'] = json_encode($links);
        }

        if (empty($data['order'])) {
            $data['order'] = 0;
        }

        HealthTool::create($data);

        return redirect()->route('health-tools.index')->with('success', 'Health tool created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $item = HealthTool::findOrFail($id);
        return view('admin.health-tools.show', compact('item'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $item = HealthTool::findOrFail($id);
        return view('admin.health-tools.edit', compact('item'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $item = HealthTool::findOrFail($id);

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'image' => 'nullable|image|max:5120',
            'links' => 'nullable|array',
            'links.*.name' => 'nullable|string|max:255',
            'links.*.url' => 'nullable|string|url',
            'order' => 'nullable|integer|min:0',
            'status' => 'nullable|in:0,1',
        ]);

        if ($request->hasFile('image')) {
            if ($item->image && Storage::disk('public')->exists($item->image)) {
                Storage::disk('public')->delete($item->image);
            }
            $data['image'] = $request->file('image')->store('health_tools', 'public');
        }

        // Process links if provided
        if ($request->has('links') && is_array($request->links)) {
            $links = [];
            foreach ($request->links as $link) {
                if (!empty($link['name']) && !empty($link['url'])) {
                    $links[] = [
                        'name' => $link['name'],
                        'url' => $link['url']
                    ];
                }
            }
            $data['links'] = json_encode($links);
        }

        if (empty($data['order'])) {
            $data['order'] = 0;
        }

        $item->update($data);

        return redirect()->route('health-tools.index')->with('success', 'Health tool updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $item = HealthTool::findOrFail($id);
        if ($item->image && Storage::disk('public')->exists($item->image)) {
            Storage::disk('public')->delete($item->image);
        }
        $item->delete();
        return redirect()->route('health-tools.index')->with('success', 'Health tool deleted successfully.');
    }
}
