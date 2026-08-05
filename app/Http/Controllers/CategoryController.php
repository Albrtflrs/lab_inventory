<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CategoryController extends Controller
{
    // ─── AJAX endpoint for inline category creation ───
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories'
        ]);

        $category = Category::create($validated);

        if ($request->wantsJson()) {
            return response()->json($category);
        }

        return redirect()->route('admin.categories.index')
                         ->with('success', 'Category created!');
    }

    // ─── Admin CRUD ──────────────────────────────────────
    public function index()
    {
        $categories = Category::withCount('items')->orderBy('name')->get();
        return Inertia::render('Admin/Categories/Index', [
            'categories' => $categories
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/Categories/Create');
    }

    public function edit(Category $category)
    {
        return Inertia::render('Admin/Categories/Edit', [
            'category' => $category
        ]);
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id
        ]);

        $category->update($validated);

        return redirect()->route('admin.categories.index')
                         ->with('success', 'Category updated!');
    }

    public function destroy(Category $category)
    {
        if ($category->items()->count() > 0) {
            return back()->with('error', 'Cannot delete category that has items.');
        }
        $category->delete();
        return redirect()->route('admin.categories.index')
                         ->with('success', 'Category deleted!');
    }
}