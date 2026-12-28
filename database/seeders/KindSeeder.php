<?php

namespace Database\Seeders;

use App\Models\Kind;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class KindSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $titles = [
            'FullStack',
            'FrontEnd',
            'BackEnd',
            'Mobile',
            'Database',
            'Desktop',
            'Language',
        ];

        foreach ($titles as $title) {
            Kind::firstOrCreate(['slug' => Str::slug($title)], ['title' => $title]);
        }
    }
}
