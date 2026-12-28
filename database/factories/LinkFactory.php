<?php

namespace Database\Factories;

use App\Models\Link;
use App\Models\LinkType;
use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Link>
 */
class LinkFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'link_type_id' => LinkType::factory(),
            'project_id' => Project::factory(),
            'title' => fake()->optional()->word(),
            'url' => fake()->url(),
        ];
    }
}
