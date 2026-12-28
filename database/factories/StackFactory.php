<?php

namespace Database\Factories;

use App\Models\Kind;
use App\Models\Stack;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Stack>
 */
class StackFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->words(3, true);

        return [
            'title' => Str::title($title),
            'slug' => Str::slug($title),
            'kind_id' => Kind::factory(),
            'description' => fake()->optional()->paragraph(),
        ];
    }
}
