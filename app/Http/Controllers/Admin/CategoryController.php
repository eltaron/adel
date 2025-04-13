<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $title = 'Categories';
        $add_url = 'categories/store';
        $edit_url = 'categories/update';
        $delete_url = 'categories/destroy';
        $data = Category::latest()->get();
        $inputs = [
            [
                'type' => 'text',
                'name' => 'name',
                'label' => 'Enter Category title',
                'required' => 'required',
            ]
        ];
        return view('admin.category.index', compact('title', 'add_url', 'edit_url', 'delete_url', 'data', 'inputs'));
    }

    // Store function
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);
        Category::create([
            'name' => $request->input('name'),
        ]);
        return redirect()->back()->with('success', 'Category created successfully!');
    }

    // Update function
    public function update(Request $request)
    {
        $id = $request->id;
        $category = Category::findOrFail($id);
        $request->validate([
            'name' => 'required|string|max:255',
        ]);
        $data = $request->only(['name']);
        $category->update($data);
        return redirect()->back()->with('success', 'Category created successfully!');
    }

    // Delete function
    public function destroy(Request $request)
    {
        $id = $request->id;
        $category = Category::findOrFail($id);
        $category->delete();
        return redirect()->back()->with('success', 'Category created successfully!');
    }
}
