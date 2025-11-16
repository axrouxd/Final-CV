<?php

namespace Database\Factories;

use App\Models\Resume;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Resume>
 */
class ResumeFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<\Illuminate\Database\Eloquent\Model>
     */
    protected $model = Resume::class;

    public function definition(): array
    {
        return [
            'user_id' => null,
            'candidate_name' => fake()->name(),
            'candidate_email' => fake()->unique()->safeEmail(),
            'candidate_phone' => fake()->optional()->phoneNumber(),
            'original_filename' => fake()->word() . '.pdf',
            'stored_filename' => fake()->uuid() . '.pdf',
            'file_path' => 'resumes/' . fake()->uuid() . '.pdf',
            'mime_type' => 'application/pdf',
            'file_size' => fake()->numberBetween(50000, 500000),
            'extracted_data' => null,
            'skills' => fake()->randomElements(['Laravel', 'React', 'MySQL', 'Docker', 'AWS', 'PHP', 'JavaScript'], 3),
            'experience' => null,
            'education' => null,
            'summary' => fake()->optional()->paragraph(),
            'ml_score' => fake()->optional()->randomFloat(2, 0, 100),
            'is_processed' => fake()->boolean(70),
            'is_selected' => false,
            'status' => fake()->randomElement(['pendiente', 'procesando', 'procesado', 'error']),
            'experiencia_laboral' => null,
            'idiomas' => null,
            'contacto' => null,
            'error_message' => null,
        ];
    }
}

