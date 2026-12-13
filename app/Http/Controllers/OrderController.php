<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function index(): View
    {
        return view('orders.index', [
            'orders' => Order::query()->with('user')->latest('id')->paginate(10),
        ]);
    }

    public function create(Request $request): View|RedirectResponse
    {
        if (! $request->user()->isOwner()) {
            if (! $request->has('product_ids')) {
                return redirect()->route('cashier.menu');
            }

            $validated = $request->validate([
                'product_ids' => ['required', 'array', 'min:1'],
                'product_ids.*' => [
                    'required',
                    'integer',
                    'distinct',
                    Rule::exists('products', 'id')->where('is_active', true),
                ],
            ]);
            $products = Product::query()
                ->with('category')
                ->whereIn('id', $validated['product_ids'])
                ->orderBy('name')
                ->get();

            return view('cashier.order-review', [
                'products' => $products,
                'total' => $products->sum('price'),
            ]);
        }

        return view('orders.create', [
            'products' => Product::query()->where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules(
            oneUnitPerItem: ! $request->user()->isOwner(),
        ));

        $order = DB::transaction(function () use ($request, $validated): Order {
            $order = Order::query()->create([
                'user_id' => $request->user()->id,
                'total' => 0,
            ]);

            $this->saveItems($order, $validated['items']);

            return $order;
        });

        return redirect()->route('orders.show', $order)->with('status', 'Order created.');
    }

    public function show(Order $order): View
    {
        return view('orders.show', [
            'order' => $order->load(['user', 'items']),
        ]);
    }

    public function updateCompletion(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'completed' => ['required', 'boolean'],
        ]);
        $order->update($validated);

        return redirect()->route('orders.show', $order)
            ->with('status', $validated['completed'] ? 'Order marked as done.' : 'Order marked as not done.');
    }

    public function edit(Order $order): View
    {
        return view('orders.edit', [
            'order' => $order->load('items'),
            'products' => Product::query()
                ->where('is_active', true)
                ->orWhereIn('id', $order->items->pluck('product_id'))
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate($this->rules(activeProductsOnly: false));

        DB::transaction(function () use ($order, $validated): void {
            $this->saveItems($order, $validated['items'], preserveSnapshots: true);
        });

        return redirect()->route('orders.show', $order)->with('status', 'Order updated.');
    }

    public function destroy(Order $order): RedirectResponse
    {
        $order->delete();

        return redirect()->route('orders.index')->with('status', 'Order deleted.');
    }

    /**
     * @return array<string, array<int, string|object>>
     */
    private function rules(bool $activeProductsOnly = true, bool $oneUnitPerItem = false): array
    {
        $productRule = Rule::exists('products', 'id');
        $quantityRules = ['required', 'integer', 'min:1'];

        if ($activeProductsOnly) {
            $productRule->where('is_active', true);
        }

        if ($oneUnitPerItem) {
            $quantityRules[] = Rule::in([1]);
        }

        return [
            'items' => ['required', 'array', 'min:1'],
            'items.*' => ['required', 'array:product_id,quantity'],
            'items.*.product_id' => ['required', 'integer', $productRule, 'distinct'],
            'items.*.quantity' => $quantityRules,
        ];
    }

    /**
     * @param  array<int, array{product_id: int|string, quantity: int|string}>  $items
     */
    private function saveItems(Order $order, array $items, bool $preserveSnapshots = false): void
    {
        $productIds = array_column($items, 'product_id');
        $products = Product::query()->whereIn('id', $productIds)->get()->keyBy('id');
        $existingItems = $preserveSnapshots
            ? $order->items()->get()->keyBy('product_id')
            : new Collection;

        $lineItems = [];
        $total = 0;

        foreach ($items as $item) {
            $productId = (int) $item['product_id'];
            $product = $products->get($productId);
            $existingItem = $existingItems->get($productId);

            if ($product === null || (! $product->is_active && $existingItem === null)) {
                throw ValidationException::withMessages([
                    'items' => 'Choose an active product for each new order item.',
                ]);
            }

            $unitPrice = $existingItem?->unit_price ?? $product->price;
            $productName = $existingItem?->product_name ?? $product->name;
            $quantity = (int) $item['quantity'];
            $lineTotal = $unitPrice * $quantity;

            $lineItems[] = [
                'product_id' => $productId,
                'product_name' => $productName,
                'unit_price' => $unitPrice,
                'quantity' => $quantity,
                'line_total' => $lineTotal,
            ];
            $total += $lineTotal;
        }

        $order->items()->delete();
        $order->items()->createMany($lineItems);
        $order->update(['total' => $total]);
    }
}
