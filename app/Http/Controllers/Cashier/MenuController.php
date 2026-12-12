<?php

namespace App\Http\Controllers\Cashier;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function __invoke(Request $request): View
    {
        $query = $request->query->all();
        $requestedProductIds = $query['product_ids'] ?? [];
        $hasUnavailableProductSelection = array_key_exists('product_ids', $query)
            && ! is_array($requestedProductIds);
        $selectedProductIds = [];

        if (is_array($requestedProductIds)) {
            foreach ($requestedProductIds as $productId) {
                $validatedProductId = is_scalar($productId)
                    ? filter_var($productId, FILTER_VALIDATE_INT)
                    : false;

                if ($validatedProductId === false) {
                    $hasUnavailableProductSelection = true;

                    continue;
                }

                $selectedProductIds[] = (int) $validatedProductId;
            }
        }

        $selectedProductIds = array_values(array_unique($selectedProductIds));
        $products = Product::query()
            ->with('category')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();
        $availableProductIds = $products->pluck('id')->all();
        $hasUnavailableProductSelection = $hasUnavailableProductSelection
            || count(array_diff($selectedProductIds, $availableProductIds)) > 0;
        $selectedProductIds = array_values(array_intersect($selectedProductIds, $availableProductIds));

        return view('cashier.menu', [
            'products' => $products,
            'categories' => Category::query()
                ->whereIn('id', $products->pluck('category_id'))
                ->orderBy('name')
                ->get(),
            'selectedProductIds' => $selectedProductIds,
            'hasUnavailableProductSelection' => $hasUnavailableProductSelection,
        ]);
    }
}
