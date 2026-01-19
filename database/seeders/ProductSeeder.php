<?php


namespace Database\Seeders;


use Illuminate\Database\Seeder;
use App\Models\Product;


class ProductSeeder extends Seeder
{
public function run(): void
{
for ($i = 1; $i <= 30; $i++) {
Product::create([
'name' => 'Product '.$i,
'description' => 'High quality SparkCart product',
'price' => rand(500, 5000),
'image' => null
]);
}
}
}
