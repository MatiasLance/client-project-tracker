<?php

namespace Database\Factories;

use App\Enums\ProjectPriority;
use App\Enums\ProjectStatus;
use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Project>
 */
class ProjectFactory extends Factory
{
    protected $model = Project::class;

    public function definition(): array
    {
        $startDate = fake()->optional()->dateTimeBetween('-2 months', '+1 month');
        $dueDate = $startDate
            ? fake()->dateTimeBetween($startDate, '+3 months')
            : fake()->optional()->dateTimeBetween('now', '+3 months');

        return [
            'client_name' => fake()->company(),
            'project_name' => fake()->catchPhrase(),
            'description' => fake()->optional()->paragraph(),
            'status' => fake()->randomElement(ProjectStatus::cases()),
            'priority' => fake()->randomElement(ProjectPriority::cases()),
            'start_date' => $startDate?->format('Y-m-d'),
            'due_date' => $dueDate?->format('Y-m-d'),
        ];
    }
}
