<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::with('parent', 'products')->paginate(15);
        return view('sistok.categories.index', compact('categories'));
    }

    public function create()
    {
        $parentCategories = Category::where('is_active', true)->whereNull('parent_id')->get();
        return view('sistok.categories.create', compact('parentCategories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'parent_id' => 'nullable|exists:categories,id',
            'description' => 'nullable|string',
        ]);

        $validated['slug'] = str()->slug($validated['name']);

        Category::create($validated);

        return redirect()->route('sistok.categories.index')->with('success', 'Kategori berhasil ditambahkan');
    }

    public function edit(Category $category)
    {
        $parentCategories = Category::where('is_active', true)->where('id', '!=', $category->id)->whereNull('parent_id')->get();
        return view('sistok.categories.edit', compact('category', 'parentCategories'));
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'parent_id' => 'nullable|exists:categories,id',
            'description' => 'nullable|string',
        ]);

        $validated['slug'] = str()->slug($validated['name']);

        $category->update($validated);

        return redirect()->route('sistok.categories.index')->with('success', 'Kategori berhasil diperbarui');
    }

    public function destroy(Category $category)
    {
        $category->delete();
        return redirect()->route('sistok.categories.index')->with('success', 'Kategori berhasil dihapus');
    }
}
