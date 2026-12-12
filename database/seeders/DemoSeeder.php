<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\UserRole;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->isProduction()) {
            throw new RuntimeException('Demo seeding is only available in local or testing environments.');
        }

        DB::transaction(function (): void {
            $owner = $this->findDemoUser('owner', 'owner@example.test', UserRole::Owner)
                ?? User::query()->firstOrCreate(
                    ['username' => 'owner'],
                    [
                        'name' => 'Demo Owner',
                        'email' => 'owner@example.test',
                        'password' => 'KedaiDemo123!',
                        'role' => UserRole::Owner,
                        'status' => 'active',
                    ],
                );
            $cashier = $this->findDemoUser('cashier', 'cashier@example.test', UserRole::Cashier)
                ?? User::query()->firstOrCreate(
                    ['username' => 'cashier'],
                    [
                        'name' => 'Demo Cashier',
                        'email' => 'cashier@example.test',
                        'password' => 'KedaiDemo123!',
                        'role' => UserRole::Cashier,
                        'status' => 'active',
                    ],
                );

            $drinks = Category::query()->firstOrCreate(['name' => 'Minuman']);
            $food = Category::query()->firstOrCreate(['name' => 'Makanan']);

            $products = [
                'Es Kopi Susu' => Product::query()->firstOrCreate(
                    ['category_id' => $drinks->id, 'name' => 'Es Kopi Susu'],
                    ['price' => 18000, 'is_active' => true],
                ),
                'Americano' => Product::query()->firstOrCreate(
                    ['category_id' => $drinks->id, 'name' => 'Americano'],
                    ['price' => 15000, 'is_active' => true],
                ),
                'Teh Lemon' => Product::query()->firstOrCreate(
                    ['category_id' => $drinks->id, 'name' => 'Teh Lemon'],
                    ['price' => 12000, 'is_active' => true],
                ),
                'Nasi Goreng' => Product::query()->firstOrCreate(
                    ['category_id' => $food->id, 'name' => 'Nasi Goreng'],
                    ['price' => 25000, 'is_active' => true],
                ),
                'Roti Bakar' => Product::query()->firstOrCreate(
                    ['category_id' => $food->id, 'name' => 'Roti Bakar'],
                    ['price' => 18000, 'is_active' => true],
                ),
            ];

            if (! Order::query()->exists()) {
                $this->createSampleOrder($cashier, [
                    ['product' => $products['Es Kopi Susu'], 'quantity' => 2],
                    ['product' => $products['Roti Bakar'], 'quantity' => 1],
                ]);
                $this->createSampleOrder($owner, [
                    ['product' => $products['Americano'], 'quantity' => 1],
                    ['product' => $products['Nasi Goreng'], 'quantity' => 1],
                ]);
            }
        });
    }

    private function findDemoUser(string $username, string $email, UserRole $role): ?User
    {
        $matchingUsers = User::query()
            ->where(function (Builder $query) use ($username, $email): void {
                $query->where('username', $username)->orWhere('email', $email);
            })
            ->get();

        if ($matchingUsers->isEmpty()) {
            return null;
        }

        if (
            $matchingUsers->count() !== 1
            || $matchingUsers->first()->username !== $username
            || $matchingUsers->first()->email !== $email
            || $matchingUsers->first()->role !== $role
        ) {
            throw new RuntimeException("A user already conflicts with the demo identity '{$username}'.");
        }

        return $matchingUsers->first();
    }

    /**
     * @param  array<int, array{product: Product, quantity: int}>  $items
     */
    private function createSampleOrder(User $user, array $items): void
    {
        $orderItems = array_map(
            static fn (array $item): array => [
                'product_id' => $item['product']->id,
                'product_name' => $item['product']->name,
                'unit_price' => $item['product']->price,
                'quantity' => $item['quantity'],
                'line_total' => $item['product']->price * $item['quantity'],
            ],
            $items,
        );
        $total = array_sum(array_column($orderItems, 'line_total'));
        $order = Order::query()->create([
            'user_id' => $user->id,
            'total' => $total,
        ]);

        $order->items()->createMany($orderItems);
    }
}
