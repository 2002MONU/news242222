<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Navbar;
use Illuminate\Http\Request;

class NavbarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $navbars = Navbar::withCount('navbar')->get();
        return view("admin.navbar.index",compact("navbars"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("admin.navbar.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $this->validate($request, [
            'name' => 'required|string|max:255',
            'status' => 'required|boolean',
            'priority' => 'required|integer|unique:navbars,priority',
        ]);

        $navbar = Navbar::create($request->all());
        return redirect()->route('navbars.index')->with('success','Navbar created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $navbar = Navbar::find($id);
        return view('admin.navbar.edit-navbar',compact('navbar'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $this->validate($request, [
            'name' => 'required|string|max:255',
            'status' => 'required|boolean',
            'priority' => 'required|integer|unique:navbars,priority,'.$id,
        ]);
        $navbar = Navbar::find($id);
        $navbar->update($request->all());
        return redirect()->route('navbars.index')->with('success','Navbar updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $navbar = Navbar::find($id);
        if (! $navbar) {
            return redirect()->route('navbars.index')->with('error', 'Navbar not found.');
        }

        try {
            $navbar->delete();
            return redirect()->route('navbars.index')->with('success', 'Navbar deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->route('navbars.index')->with('error', 'Failed to delete navbar.');
        }
    }
}
