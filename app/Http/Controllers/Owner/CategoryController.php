<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index(): View
    {
        return view('owner.categories.index', [
            'categories' => Category::query()->orderBy('name')->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('owner.categories.create');
    }

    public function store(Request $request): RedirectResponse
    {
        Category::query()->create($request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:categories,name'],
        ]));

        return redirect()->route('owner.categories.index')->with('status', 'Category created.');
    }

    public function edit(Category $category): View
    {
        return view('owner.categories.edit', [
            'category' => $category,
        ]);
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $category->update($request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('categories', 'name')->ignore($category),
            ],
        ]));

        return redirect()->route('owner.categories.index')->with('status', 'Category updated.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->products()->exists()) {
            return back()->withErrors([
                'category' => 'Move or remove this category\'s products before deleting it.',
            ]);
        }

        $category->delete();

        return redirect()->route('owner.categories.index')->with('status', 'Category deleted.');
    }
}
