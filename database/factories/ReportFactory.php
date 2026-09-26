<?php

namespace Database\Factories;

use App\Models\Article;
use App\Models\Report;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Report>
 */
class ReportFactory extends Factory
{
    protected $model = Report::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'reason' => fake()->randomElement(['spam', 'harassment', 'inappropriate', 'misinformation', 'other']),
            'description' => fake()->sentence(),
            'status' => 'pending',
            'user_id' => User::factory(),
            'reportable_id' => Article::factory(),
            'reportable_type' => Article::class,
        ];
    }

    /**
     * Indicate the report status.
     */
    public function status(string $status): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => $status,
        ]);
    }
}
