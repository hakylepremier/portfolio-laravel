<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Project;
use App\Models\Stage;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Project>
 */
class ProjectFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->words(4, true);

        return [
            'title' => Str::title($title),
            'slug' => Str::slug($title),
            'summary' => fake()->text(150),
            'description' => fake()->optional()->paragraph(),
            'stage_id' => Stage::factory(),
            'category_id' => Category::factory(),
            'published' => fake()->boolean(),
            'content' => fake()->optional()->paragraphs(3, true),
            'order' => fake()->numberBetween(1, 5),
        ];
    }
}
