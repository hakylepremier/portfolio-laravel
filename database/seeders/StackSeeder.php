<?php

namespace Database\Seeders;

use App\Models\Kind;
use App\Models\Stack;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class StackSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->call(KindSeeder::class);

        $stacks = [
            'fullstack' => ['Laravel', 'Next.js'],
            'frontend' => ['React', 'Material UI', 'Tailwind Css', 'Sass', 'Pug', 'Tamagui', 'HTML & CSS', 'Vanilla JavaScript'],
            'backend' => ['Express', 'Firebase', 'Supabase'],
            'database' => ['MongoDB', 'PostgresSql', 'MySql'],
            'mobile' => ['React Native(Expo)', 'React Native(Cli)', 'Expo Router', 'React Native Navigation'],
            'language' => ['Typescript'],
        ];

        foreach ($stacks as $kind => $titles) {
            $kindId = Kind::where('slug', $kind)->value('id');

            foreach ($titles as $title) {
                Stack::firstOrCreate(['slug' => Str::slug($title)], ['title' => $title, 'kind_id' => $kindId]);
            }
        }
    }
}
