<?php

namespace Database\Factories;

use App\Models\Document;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Document>
 */
class DocumentFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<\Illuminate\Database\Eloquent\Model>
     */
    protected $model = Document::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'title' => fake()->sentence(3),
            'original_filename' => fake()->word() . '.pdf',
            'stored_filename' => fake()->uuid() . '.pdf',
            'file_path' => 'documents/' . fake()->uuid() . '.pdf',
            'mime_type' => 'application/pdf',
            'file_size' => fake()->numberBetween(1000, 100000),
            'document_type' => fake()->randomElement(['DNI', 'Certificado', 'Constancia', 'Otro']),
            'description' => fake()->optional()->sentence(),
            'metadata' => null,
            'is_processed' => fake()->boolean(70),
        ];
    }
}

