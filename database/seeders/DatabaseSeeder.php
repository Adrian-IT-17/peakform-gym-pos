<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Product;
use App\Models\User;
use App\Services\SaleService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Auth;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $users = collect([
            ['username' => 'admin', 'full_name' => 'Store Admin', 'password' => 'Admin@12345'],
            ['username' => 'marco', 'full_name' => 'Marco Reyes', 'password' => 'Staff@12345'],
            ['username' => 'lea', 'full_name' => 'Lea Santos', 'password' => 'Staff@12345'],
        ])->map(fn ($user) => User::create($user));

        $products = collect([
            ['Adjustable Dumbbell Set', 6499.00, 18], ['Olympic Barbell + Plates Set', 12999.00, 8], ['Cast Iron Kettlebell 12 kg', 1899.00, 15],
            ['Premium Yoga Mat', 899.00, 20], ['Resistance Band Set', 699.00, 4], ['Speed Jump Rope', 349.00, 25],
            ['Weightlifting Gloves', 749.00, 12], ['Leather Lifting Belt', 1499.00, 5], ['High-Density Foam Roller', 999.00, 10],
            ['Whey Protein 2 lb', 2499.00, 14], ['Creatine Monohydrate 300 g', 1199.00, 9], ['Protein Shaker Bottle', 399.00, 30],
            ['Quick-Dry Gym Towel', 299.00, 22], ['Adjustable Ankle Weights', 1299.00, 3], ['Doorway Pull-Up Bar', 1699.00, 0],
        ])->map(fn ($item) => Product::create(['name' => $item[0], 'price' => $item[1], 'stock_quantity' => $item[2], 'image' => null]));

        $customers = collect([
            ['Ana Villanueva', 'ana.v@example.com', '09171234567'], ['Joshua Lim', 'joshua.lim@example.com', '09182345678'],
            ['Camille Dizon', 'camille.d@example.com', '09203456789'], ['Paolo Mendoza', 'paolo.m@example.com', '09214567890'],
            ['Sofia Garcia', 'sofia.g@example.com', '09325678901'], ['Miguel Torres', 'miguel.t@example.com', '09336789012'],
            ['Bianca Cruz', 'bianca.c@example.com', '09447890123'], ['Nathan Flores', 'nathan.f@example.com', null],
        ])->map(fn ($item) => Customer::create(['full_name' => $item[0], 'email' => $item[1], 'phone' => $item[2]]));

        $service = app(SaleService::class);
        foreach (range(0, 14) as $index) {
            $product = $products[$index % 12];
            Auth::login($users[$index % $users->count()]);
            $service->record($product->id, $index % 3 === 0 ? null : $customers[$index % $customers->count()]->id, ($index % 2) + 1);
        }

        Auth::logout();
    }
}
