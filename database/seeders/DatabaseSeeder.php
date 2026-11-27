<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\DeliveryZone;
use App\Models\Ingredient;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['email' => 'admin@panaderia.test'], [
            'name' => 'Administrador',
            'password' => 'password',
            'is_admin' => true,
        ]);

        $productos = [
            'Panes' => [['Pan francés', 0.5, 100], ['Pan integral', 0.8, 60], ['Ciabatta', 1.5, 40]],
            'Pasteles' => [['Torta de chocolate', 45, 10], ['Pastel de tres leches', 38, 8]],
            'Bocaditos' => [['Empanada de carne', 4.5, 50], ['Croissant', 3.5, 40]],
        ];

        foreach ($productos as $cat => $items) {
            $category = Category::create(['name' => $cat, 'slug' => Str::slug($cat)]);
            foreach ($items as [$name, $price, $stock]) {
                $category->products()->create([
                    'name' => $name,
                    'slug' => Str::slug($name),
                    'description' => "$name recién horneado.",
                    'price' => $price,
                    'stock' => $stock,
                ]);
            }
        }

        DeliveryZone::insert([
            ['name' => 'Centro', 'fee' => 3, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Zona norte', 'fee' => 6, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
        ]);

        foreach (['Harina' => 'kg', 'Azúcar' => 'kg', 'Levadura' => 'g', 'Mantequilla' => 'kg'] as $n => $u) {
            Ingredient::create(['name' => $n, 'unit' => $u, 'stock' => 20, 'min_stock' => 5]);
        }
    }
}
