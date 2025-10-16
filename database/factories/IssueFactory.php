<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Issue;
use App\Models\Project;
use App\Models\User;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Issue>
 */
class IssueFactory extends Factory
{

    protected $model = Issue::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
           'project_id' => Project::factory(),
            'creator_id' => User::factory(),
            'assignee_id' => User::factory(),
            'code' => strtoupper(fake()->bothify('ISSUE-###')),
            'title' => fake()->sentence(4),
            'description' => fake()->paragraph(),
            'status' => fake()->randomElement(['open', 'in_progress', 'closed']),
            'priority' => fake()->randomElement(['low', 'medium', 'high']),
            'window_due' => [
                'start' => fake()->dateTimeThisMonth(),
                'end' => fake()->dateTimeThisMonth('+1 week')
            ],
        ];
    }
}
