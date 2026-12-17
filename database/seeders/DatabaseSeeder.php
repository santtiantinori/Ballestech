<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        \Illuminate\Support\Facades\DB::transaction(function () {
            User::firstOrCreate(['email' => 'admin@ballestech.com'], [
                'name' => 'Administración demo', 'role' => 'admin', 'password' => '12345678',
            ]);
            $client = \App\Models\Client::firstOrCreate(['email' => 'cliente@ballestech.test'], [
                'name' => 'Cliente', 'last_name' => 'Demo', 'dni' => '99999990', 'password' => 'DemoBalles2026!',
            ]);
            $category = \App\Models\Category::firstOrCreate(['name' => 'Periféricos demo']);
            $brand = \App\Models\Brand::firstOrCreate(['name' => 'BallesTech demo']);
            $product = \App\Models\Product::firstOrCreate(['model' => 'Mouse demo'], [
                'category_id' => $category->id, 'brand_id' => $brand->id,
                'stock' => 12, 'purchase_price' => 5000, 'sale_price' => 9900,
            ]);
            $product->categories()->syncWithoutDetaching([$category->id]);
            foreach (['pendiente', 'pagado', 'entregado'] as $status) {
                $order = $client->orders()->firstOrCreate(['status' => $status], ['total' => $product->sale_price]);
                if ($order->wasRecentlyCreated) {
                    $order->items()->create([
                        'product_id' => $product->id, 'quantity' => 1,
                        'unit_price' => $product->sale_price, 'subtotal' => $product->sale_price,
                    ]);
                    $product->decrement('stock');
                }
            }
        });
    }
}
