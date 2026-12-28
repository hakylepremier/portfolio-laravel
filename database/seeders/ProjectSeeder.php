<?php

namespace Database\Seeders;

use App\Enums\HomepageSection;
use App\Models\Category;
use App\Models\LinkType;
use App\Models\Project;
use App\Models\Stack;
use App\Models\Stage;
use App\Models\Type;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $projects = [
            [
                'title' => 'Responsive News Homepage',
                'summary' => 'This is a challenge posed by Frontend Mentor to build a simple news website homepage.',
                'category' => 'communication',
                'stacks' => ['html-css', 'vanilla-javascript'],
                'site' => 'https://hakylepremier.github.io/responsive-news-homepage-frontend/',
                'code' => 'https://github.com/hakylepremier/responsive-news-homepage-frontend',
            ],
            [
                'title' => 'Room Homepage',
                'summary' => 'This is a challenge posed by Frontend Mentor to build furniture showcase homepage',
                'category' => 'ecommerce',
                'stacks' => ['pug', 'sass', 'vanilla-javascript'],
                'site' => 'https://room-homepage-haky.netlify.app/',
                'code' => 'https://github.com/hakylepremier/room-homepage-frontend',
            ],
        ];

        foreach ($projects as $data) {
            $project = Project::firstOrCreate(['slug' => Str::slug($data['title'])], [
                'title' => $data['title'],
                'summary' => $data['summary'],
                'stage_id' => Stage::where('name', 'Released')->value('id'),
                'category_id' => Category::where('slug', $data['category'])->value('id'),
                'order' => 6,
                'section' => HomepageSection::Side,
            ]);

            $project->types()->sync(Type::where('slug', 'frontend')->pluck('id'));
            $project->stacks()->sync(Stack::whereIn('slug', $data['stacks'])->pluck('id'));

            foreach (['live-site' => ['Visit Site', $data['site']], 'github' => ['See the code', $data['code']]] as $type => [$title, $url]) {
                $project->links()->firstOrCreate(['url' => $url], [
                    'title' => $title,
                    'link_type_id' => LinkType::where('slug', $type)->value('id'),
                    'order' => 10,
                ]);
            }
        }
    }
}
