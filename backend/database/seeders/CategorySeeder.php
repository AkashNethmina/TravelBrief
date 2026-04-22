<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Nature',
            'Nature/Adventure',
            'Wildlife',
            'Religious',
            'History',
            'Industrial',
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['slug' => Str::slug($category)], // check by slug
                [
                    'category_name' => $category,
                ]
            );
        }
    }

}