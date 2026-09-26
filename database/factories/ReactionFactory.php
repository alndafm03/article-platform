<?php

namespace Database\Factories;

use App\Models\Article;
use App\Models\Reaction;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Reaction>
 */
class ReactionFactory extends Factory
{
    protected $model = Reaction::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'type' => fake()->randomElement(['like', 'dislike', 'love', 'angry', 'sad']),
            'user_id' => User::factory(),
            'reactable_id' => Article::factory(),
            'reactable_type' => Article::class,
        ];
    }

    /**
     * Indicate the reaction type.
     */
    public function type(string $type): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => $type,
        ]);
    }
}
