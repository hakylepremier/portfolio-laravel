<?php

namespace Database\Seeders;

use App\Models\Type;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $titles = [
            'FrontEnd',
            'BackEnd',
            'FullStack',
            'Api',
            'Mobile',
            'Data Science',
            'Cli Tool',
            'Desktop',
            'Cross platform',
        ];

        foreach ($titles as $title) {
            Type::firstOrCreate(['slug' => Str::slug($title)], ['title' => $title]);
        }
    }
}
