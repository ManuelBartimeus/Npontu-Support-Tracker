<?php

namespace Database\Factories;

use App\Models\Activity;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ActivityFactory extends Factory
{
    protected $model = Activity::class;

    public function definition(): array
    {
        return [
            'title'       => fake()->sentence(4),
            'description' => fake()->paragraph(2),
            'category'    => fake()->randomElement([
                'Monitoring', 'Verification', 'Backup', 'Security',
                'Infrastructure', 'Database', 'Application', 'Reporting', 'General',
            ]),
            'priority'    => fake()->randomElement(['low', 'medium', 'high', 'critical']),
            'created_by'  => User::factory(),
            'active'      => true,
        ];
    }
}
