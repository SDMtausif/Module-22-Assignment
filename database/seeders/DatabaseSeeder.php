<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\Slider;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $brands = $this->seedNamed(Brand::class, 'brands', ['Nova', 'Orbit', 'Zenith', 'Pulse', 'Terra', 'Aero']);
        $categories = $this->seedNamed(Category::class, 'categories', ['Phones', 'Laptops', 'Audio', 'Watches', 'Cameras', 'Accessories']);

        $products = [
            ['Nova X1 Phone', 'Nova', 'Phones', 18999, 'A 6.5 inch smartphone with a long lasting battery and dual camera.'],
            ['Orbit Lite Phone', 'Orbit', 'Phones', 12499, 'A lightweight everyday phone with expandable storage.'],
            ['Zenith Book 14', 'Zenith', 'Laptops', 64999, 'A 14 inch laptop suited to study and office work.'],
            ['Nova Work 15', 'Nova', 'Laptops', 72500, 'A 15 inch laptop with a comfortable keyboard and fast storage.'],
            ['Pulse Wireless Headphones', 'Pulse', 'Audio', 3499, 'Over-ear wireless headphones with soft cushions.'],
            ['Pulse Mini Speaker', 'Pulse', 'Audio', 1999, 'A portable speaker with clear sound for small rooms.'],
            ['Orbit Smart Watch', 'Orbit', 'Watches', 4999, 'A smart watch with step tracking and notifications.'],
            ['Terra Classic Watch', 'Terra', 'Watches', 2799, 'A simple analog watch with a durable strap.'],
            ['Aero Action Camera', 'Aero', 'Cameras', 8999, 'A compact action camera for travel videos.'],
            ['Zenith Photo Pro', 'Zenith', 'Cameras', 45999, 'A digital camera with interchangeable lenses.'],
            ['Terra Laptop Backpack', 'Terra', 'Accessories', 1599, 'A water resistant backpack with a padded laptop sleeve.'],
            ['Aero Power Bank', 'Aero', 'Accessories', 1299, 'A 10000 mAh power bank with two output ports.'],
        ];

        foreach ($products as $index => [$name, $brand, $category, $price, $description]) {
            Product::create([
                'brand_id' => $brands[$brand],
                'category_id' => $categories[$category],
                'name' => $name,
                'slug' => Str::slug($name),
                'image' => 'images/products/'.Str::slug($name).'.svg',
                'price' => $price,
                'description' => $description,
                'is_featured' => $index % 2 === 0,
            ]);
        }

        $sliders = [
            ['New Arrivals', 'Fresh gadgets for study and work'],
            ['Great Sound', 'Headphones and speakers for every budget'],
            ['Travel Ready', 'Cameras, bags and power banks'],
        ];

        foreach ($sliders as $index => [$title, $subtitle]) {
            Slider::create([
                'title' => $title,
                'subtitle' => $subtitle,
                'image' => 'images/sliders/slide-'.($index + 1).'.svg',
            ]);
        }
    }

    /** Create brands or categories and return their IDs keyed by name. */
    private function seedNamed(string $model, string $folder, array $names): array
    {
        $ids = [];

        foreach ($names as $name) {
            $ids[$name] = $model::create([
                'name' => $name,
                'slug' => Str::slug($name),
                'image' => "images/{$folder}/".Str::slug($name).'.svg',
            ])->id;
        }

        return $ids;
    }
}
