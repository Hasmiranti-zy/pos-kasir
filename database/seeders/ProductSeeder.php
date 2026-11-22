<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $makanan = Category::where('name', 'Makanan')->first();
        $minuman = Category::where('name', 'Minuman')->first();
        $snack = Category::where('name', 'Snack')->first();
        $lainnya = Category::where('name', 'Lainnya')->first();

        $products = [
            // Makanan
            [
                'category_id' => $makanan->id,
                'name' => 'Nasi Goreng',
                'price' => 15000,
                'stock' => 50,
                'description' => 'Nasi goreng spesial dengan telur dan bumbu racikan khas.',
                'is_featured' => true,
            ],
            [
                'category_id' => $makanan->id,
                'name' => 'Mie Ayam',
                'price' => 13000,
                'stock' => 45,
                'description' => 'Mie kenyal dengan potongan ayam kecap manis gurih dan pangsit renyah.',
                'is_featured' => true,
            ],
            [
                'category_id' => $makanan->id,
                'name' => 'Ayam Geprek',
                'price' => 17000,
                'stock' => 40,
                'description' => 'Ayam goreng krispi renyah ditumbuk dengan sambal bawang segar pedas.',
                'is_featured' => true,
            ],
            [
                'category_id' => $makanan->id,
                'name' => 'Nasi Ayam Bakar',
                'price' => 20000,
                'stock' => 30,
                'description' => 'Ayam bakar rempah bumbu kecap manis legit disajikan dengan lalapan.',
                'is_featured' => false,
            ],

            // Minuman
            [
                'category_id' => $minuman->id,
                'name' => 'Es Teh Manis',
                'price' => 4000,
                'stock' => 100,
                'description' => 'Seduhan teh melati wangi dengan gula asli dan es batu dingin.',
                'is_featured' => true,
            ],
            [
                'category_id' => $minuman->id,
                'name' => 'Es Jeruk',
                'price' => 6000,
                'stock' => 60,
                'description' => 'Perasan jeruk peras asli kaya rasa dan segar.',
                'is_featured' => false,
            ],
            [
                'category_id' => $minuman->id,
                'name' => 'Kopi Hitam',
                'price' => 7000,
                'stock' => 50,
                'description' => 'Kopi tubruk robusta khas nusantara dengan aroma kuat.',
                'is_featured' => false,
            ],
            [
                'category_id' => $minuman->id,
                'name' => 'Es Kopi Susu',
                'price' => 12000,
                'stock' => 45,
                'description' => 'Kopi espresso berpadu susu segar kental dan gula aren legit.',
                'is_featured' => true,
            ],

            // Snack
            [
                'category_id' => $snack->id,
                'name' => 'Kentang Goreng',
                'price' => 10000,
                'stock' => 40,
                'description' => 'French fries renyah keemasan dengan taburan bumbu gurih.',
                'is_featured' => false,
            ],
            [
                'category_id' => $snack->id,
                'name' => 'Pisang Goreng',
                'price' => 8000,
                'stock' => 35,
                'description' => 'Pisang kepok manis pilihan digoreng tepung krispi panas-panas.',
                'is_featured' => false,
            ],
            [
                'category_id' => $snack->id,
                'name' => 'Roti Bakar',
                'price' => 11000,
                'stock' => 25,
                'description' => 'Roti bakar panggang mentega dengan meses coklat dan keju parut.',
                'is_featured' => true,
            ],

            // Lainnya
            [
                'category_id' => $lainnya->id,
                'name' => 'Air Mineral',
                'price' => 3000,
                'stock' => 120,
                'description' => 'Air mineral botol 600ml higienis menyegarkan dahaga.',
                'is_featured' => false,
            ],
            [
                'category_id' => $lainnya->id,
                'name' => 'Kerupuk',
                'price' => 2000,
                'stock' => 80,
                'description' => 'Kerupuk putih blek renyah gurih pelengkap santapan.',
                'is_featured' => false,
            ],
        ];

        foreach ($products as $item) {
            Product::updateOrCreate(
                ['name' => $item['name']],
                $item
            );
        }
    }
}
