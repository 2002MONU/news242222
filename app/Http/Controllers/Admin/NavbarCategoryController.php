<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Navbar;
use App\Models\NavbarCategory;
use Illuminate\Http\Request;

class NavbarCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Allow optional filtering by navbar_id
        $navbarId = request()->query('navbar_id');
        if ($navbarId) {
            $categories = NavbarCategory::with('navbarcategory')->where('navbar_id', $navbarId)->get();
        } else {
            $categories = NavbarCategory::with('navbarcategory')->get();
        }
        return view("admin.navbar-category.index", compact("categories"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $categories = Navbar::where('status',1)->get();
        return view("admin.navbar-category.create", compact("categories"));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $this->validate($request, [
            'navbar_id' => 'required|exists:navbars,id',
            'name' => 'required|string|max:255',
            'status' => 'required|boolean',
            'priority' => 'required|integer|unique:navbar_categories,priority',
        ]);
        $category = NavbarCategory::create($request->all());
        return redirect()->route('navbar-subcategories.index')->with('success','Navbar Category created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $navbar = NavbarCategory::find($id);
        if (!$navbar) {
            return redirect()->route('navbar-subcategories.index')->with('error', 'Navbar Category not found.');
        }
        $categories = Navbar::where('status', 1)->get();
        return view('admin.navbar-category.edit-navbar-category', compact('navbar', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $category = NavbarCategory::find($id);
        if (! $category) {
            return redirect()->route('navbar-subcategories.index')->with('error', 'Navbar Category not found.');
        }

        $this->validate($request, [
            'navbar_id' => 'required|exists:navbars,id',
            'name' => 'required|string|max:255',
            'status' => 'required|boolean',
            'priority' => 'required|integer|unique:navbar_categories,priority,' . $id,
        ]);

        $category->update($request->all());
        return redirect()->route('navbar-subcategories.index')->with('success', 'Navbar Category updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $category = NavbarCategory::find($id);
        if (! $category) {
            return redirect()->route('navbar-subcategories.index')->with('error', 'Navbar Category not found.');
        }

        try {
            $category->delete();
            return redirect()->route('navbar-subcategories.index')->with('success', 'Navbar Category deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->route('navbar-subcategories.index')->with('error', 'Failed to delete Navbar Category.');
        }
    }
}
