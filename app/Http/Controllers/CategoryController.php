<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'cat_name' => 'required',
            'cat_color' => 'required'
        ]);

        Category::create($request->all());

        return redirect()->route('categories.index')
                         ->with('success', 'Category added successfully');
    }

    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'cat_name' => 'required',
            'cat_color' => 'required'
        ]);

        $category->update($request->all());

        return redirect()->route('categories.index')
                         ->with('success', 'Category updated successfully');
    }

    public function destroy(Category $category)
    {
        try {
            $category->delete();
            return redirect()->route('categories.index')
                             ->with('success', 'Category deleted successfully');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->route('categories.index')
                             ->with('error', 'Cannot delete this category because it has products associated with it. Please delete the products first or update the database cascade settings.');
        } catch (\Exception $e) {
            return redirect()->route('categories.index')
                             ->with('error', 'Error deleting category: ' . $e->getMessage());
        }
    }
}