<?php

namespace Database\Factories;

use App\Models\JobPosting;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\JobPosting>
 */
class JobPostingFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<\Illuminate\Database\Eloquent\Model>
     */
    protected $model = JobPosting::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'title' => fake()->jobTitle(),
            'description' => fake()->paragraphs(3, true),
            'department' => fake()->optional()->randomElement(['Tecnología', 'Recursos Humanos', 'Ventas', 'Marketing']),
            'location' => fake()->optional()->city(),
            'employment_type' => fake()->randomElement(['full-time', 'part-time', 'contract']),
            'required_skills' => fake()->randomElements(['Laravel', 'React', 'MySQL', 'Docker', 'AWS', 'PHP', 'JavaScript', 'Python'], 3),
            'preferred_skills' => fake()->optional()->randomElements(['Kubernetes', 'GraphQL', 'TypeScript'], 2),
            'min_experience_years' => fake()->optional()->numberBetween(0, 10),
            'education_level' => fake()->optional()->randomElement(['Secundaria', 'Técnico', 'Universitario', 'Postgrado']),
            'salary_min' => fake()->optional()->numberBetween(2000, 5000),
            'salary_max' => fake()->optional()->numberBetween(5000, 10000),
            'is_active' => true,
            'closing_date' => fake()->optional()->dateTimeBetween('now', '+3 months'),
            'status' => 'active',
            'modalidad' => null,
            'ciudad' => null,
            'nivel' => null,
            'soft_skills' => null,
            'onet_code' => null,
            'esco_code' => null,
            'ml_metadata' => null,
        ];
    }
}

