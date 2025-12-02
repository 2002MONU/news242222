<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Breaking;

use Illuminate\Support\Facades\Storage;

class BreakingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $breakings = Breaking::all();
        return view('admin.breaking.index', compact('breakings'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.breaking.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'status' => 'required|boolean',
            'priority' => 'required|string|max:50|unique:breakings,priority',
        ]);

        $data = $request->only(['name', 'status', 'priority']);
        Breaking::create($data);
        return redirect()->route('breakings.index')->with('success', 'Breaking created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $breaking = Breaking::findOrFail($id);
        return view('admin.breaking.show', compact('breaking'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $breaking = Breaking::findOrFail($id);
        return view('admin.breaking.edit', compact('breaking'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $breaking = Breaking::findOrFail($id);
        $request->validate([
            'name' => 'required|string|max:255',
            'status' => 'required|boolean',
            'priority' => 'required|string|max:50|unique:breakings,priority,' . $id,
        ]);

        $breaking->update($request->only(['name', 'status', 'priority']));
        return redirect()->route('breakings.index')->with('success', 'Breaking updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $breaking = Breaking::findOrFail($id);
        $breaking->delete();
        return redirect()->route('breakings.index')->with('success', 'Breaking deleted successfully.');
    }
}
