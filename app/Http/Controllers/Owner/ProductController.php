<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        return view('owner.products.index', [
            'products' => Product::query()
                ->with('category')
                ->when($request->filled('category_id'), function ($query) use ($request): void {
                    $query->where('category_id', $request->integer('category_id'));
                })
                ->latest('id')
                ->paginate(10)
                ->withQueryString(),
            'categories' => Category::query()->orderBy('name')->get(),
            'selectedCategoryId' => $request->integer('category_id'),
        ]);
    }

    public function create(): View
    {
        return view('owner.products.create', [
            'categories' => Category::query()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Product::query()->create($request->validate($this->rules()));

        return redirect()->route('owner.products.index')->with('status', 'Product created.');
    }

    public function edit(Product $product): View
    {
        return view('owner.products.edit', [
            'product' => $product,
            'categories' => Category::query()->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $product->update($request->validate($this->rules()));

        return redirect()->route('owner.products.index')->with('status', 'Product updated.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        if ($product->orderItems()->exists()) {
            return back()->withErrors([
                'product' => 'This product has order history and cannot be deleted. Deactivate it instead.',
            ]);
        }

        $product->delete();

        return redirect()->route('owner.products.index')->with('status', 'Product deleted.');
    }

    /**
     * @return array<string, array<int, string>>
     */
    private function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'price' => ['required', 'integer', 'min:0'],
            'is_active' => ['required', 'boolean'],
        ];
    }
}
