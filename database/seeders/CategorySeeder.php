<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $titles = [
            'Productivity',
            'Ecommerce',
            'Finance',
            'Education',
            'Health and Fitness',
            'Entertainment',
            'Communication',
            'Data Analysis',
            'Social Media',
            'Travel and Transportation',
        ];

        foreach ($titles as $title) {
            Category::firstOrCreate(['slug' => Str::slug($title)], ['title' => $title]);
        }
    }
}
