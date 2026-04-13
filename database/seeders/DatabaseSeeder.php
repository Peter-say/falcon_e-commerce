<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\Brand;
use App\Models\Product;
use Illuminate\Database\Seeder;

// $fakar->addProvider(new ProductFactory($fakar));


class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $product_specifications = [
            [
                'label' => 'Processor',
                'property' => '2.3GHz quad-core Intel Core i5',
            ],
            [
                'label' => 'Memory',
                'property' => '8GB of 2133MHz LPDDR3 onboard memory',
            ],
            [
                'label' => 'Brand Name',
                'property' => 'Apple',
            ],
            [
                'label' => 'Model',
                'property' => 'Mac Book Pro',
            ],
            [
                'label' => 'Display',
                'property' => '13.3-inch (diagonal) LED-backlit display with IPS technology',
            ],
            [
                'label' => 'Storage',
                'property' => '512GB SSD',
            ],
            [
                'label' => 'Graphics',
                'property' => 'Intel Iris Plus Graphics 655',
            ],
            [
                'label' => 'Weight',
                'property' => '7.15 pounds',
            ],
            [
                'label' => 'Finish',
                'property' => 'Silver, Space Gray',
            ],

        ];
        $this->call(UserSeeder::class);
        $this->call(ProductCategorySeeder::class);
        $this->call(CountryTableSeeder::class);
        $this->call(StateTableSeeder::class);
        $this->call(CurrencyTableSeeder::class);
        $this->call(StoresTableSeeder::class);
        $this->call(BrandsTableSeeder::class);
        $this->call(WalletSeeder::class);
        Product::factory(30)
        ->afterCreating(function ($product) use ($product_specifications) {
            foreach ($product_specifications as $specification) {
                $product->specifications()->create([
                    'label' => $specification['label'],
                    'property' => $specification['property'],
                ]);
            }
        })->create();

    }
}
