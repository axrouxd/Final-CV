<?php

namespace Database\Factories;

use App\Models\JobPosting;
use App\Models\Resume;
use App\Models\ResumeAnalysis;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ResumeAnalysis>
 */
class ResumeAnalysisFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<\Illuminate\Database\Eloquent\Model>
     */
    protected $model = ResumeAnalysis::class;

    public function definition(): array
    {
        return [
            'resume_id' => Resume::factory(),
            'job_posting_id' => JobPosting::factory(),
            'overall_score' => fake()->randomFloat(2, 0, 100),
            'skills_match_score' => fake()->randomFloat(2, 0, 100),
            'experience_score' => fake()->randomFloat(2, 0, 100),
            'education_score' => fake()->randomFloat(2, 0, 100),
            'skill_matches' => fake()->randomElements(['Laravel', 'React', 'MySQL'], 2),
            'missing_skills' => fake()->randomElements(['Docker', 'AWS'], 1),
            'strengths' => [fake()->sentence(), fake()->sentence()],
            'weaknesses' => [fake()->sentence()],
            'recommendation' => fake()->randomElement(['Recomendado', 'Considerar', 'No recomendado']),
            'processing_status' => fake()->randomElement(['pending', 'processing', 'completed', 'failed']),
            'error_message' => null,
        ];
    }
}

