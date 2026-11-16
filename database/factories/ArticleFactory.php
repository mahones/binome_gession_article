<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Article>
 */
class ArticleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = rtrim(fake()->unique()->sentence(rand(4, 8)), '.');

        return [
            'title' => $title,
            'slug' => Str::slug($title),
            'body' => implode("\n\n", fake()->paragraphs(rand(3, 5))),
            'image' => null,
            'is_published' => fake()->boolean(85),
            'user_id' => User::factory(),
        ];
    }

    /**
     * Article publié.
     */
    public function published(): static
    {
        return $this->state(fn (array $attributes) => ['is_published' => true]);
    }
}
