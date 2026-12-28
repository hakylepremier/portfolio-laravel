<?php

namespace Database\Seeders;

use App\Models\LinkType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class LinkTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $titles = [
            'Github',
            'Live Site',
            'Youtube',
        ];

        foreach ($titles as $title) {
            LinkType::firstOrCreate(['slug' => Str::slug($title)], ['title' => $title]);
        }
    }
}
