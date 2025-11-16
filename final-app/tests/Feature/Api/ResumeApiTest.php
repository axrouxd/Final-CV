<?php

use App\Models\JobPosting;
use App\Models\Resume;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;

uses(RefreshDatabase::class);

beforeEach(function () {
    Storage::fake('local');
    $this->user = User::factory()->create();
    Sanctum::actingAs($this->user);
});

test('puede listar CVs', function () {
    Resume::factory()->count(5)->create();

    $response = $this->getJson('/api/resumes');

    $response->assertStatus(200)
        ->assertJsonStructure([
            'data' => [
                '*' => ['id', 'candidate_name', 'candidate_email', 'created_at']
            ]
        ]);

    expect($response->json('data'))->toHaveCount(5);
});

test('puede filtrar CVs por oferta de trabajo', function () {
    $jobPosting = JobPosting::factory()->create();
    $resume1 = Resume::factory()->create();
    $resume2 = Resume::factory()->create();

    // Crear análisis para relacionar
    $resume1->analyses()->create([
        'job_posting_id' => $jobPosting->id,
        'status' => 'completed',
    ]);

    $response = $this->getJson("/api/resumes?job_posting_id={$jobPosting->id}");

    $response->assertStatus(200);
    expect($response->json('data'))->toHaveCount(1);
});

test('puede filtrar CVs por estado de selección', function () {
    Resume::factory()->count(3)->create(['is_selected' => true]);
    Resume::factory()->count(2)->create(['is_selected' => false]);

    $response = $this->getJson('/api/resumes?is_selected=true');

    $response->assertStatus(200);
    expect($response->json('data'))->toHaveCount(3);
});

test('puede subir un CV', function () {
    $file = UploadedFile::fake()->create('cv.pdf', 100);

    $response = $this->postJson('/api/resumes', [
        'file' => $file,
        'candidate_name' => 'Juan Pérez',
        'candidate_email' => 'juan@example.com',
        'candidate_phone' => '123456789',
    ]);

    $response->assertStatus(201)
        ->assertJsonStructure([
            'id',
            'candidate_name',
            'candidate_email',
            'original_filename',
            'stored_filename',
            'file_path',
        ]);

    expect($response->json('candidate_name'))->toBe('Juan Pérez');
    expect($response->json('candidate_email'))->toBe('juan@example.com');

    Storage::disk('local')->assertExists($response->json('file_path'));
});

test('valida campos requeridos al subir CV', function () {
    $response = $this->postJson('/api/resumes', []);

    $response->assertStatus(422)
        ->assertJsonValidationErrors(['file', 'candidate_name', 'candidate_email']);
});

test('valida formato de archivo CV', function () {
    $file = UploadedFile::fake()->create('cv.txt', 100);

    $response = $this->postJson('/api/resumes', [
        'file' => $file,
        'candidate_name' => 'Juan Pérez',
        'candidate_email' => 'juan@example.com',
    ]);

    $response->assertStatus(422)
        ->assertJsonValidationErrors(['file']);
});

test('puede ver un CV específico', function () {
    $resume = Resume::factory()->create();

    $response = $this->getJson("/api/resumes/{$resume->id}");

    $response->assertStatus(200)
        ->assertJson([
            'id' => $resume->id,
            'candidate_name' => $resume->candidate_name,
        ])
        ->assertJsonStructure(['analyses']);
});

test('puede analizar CV contra una oferta', function () {
    $resume = Resume::factory()->create();
    $jobPosting = JobPosting::factory()->create();

    $response = $this->postJson("/api/resumes/{$resume->id}/analyze", [
        'job_posting_id' => $jobPosting->id,
    ]);

    $response->assertStatus(200)
        ->assertJson([
            'message' => 'Análisis iniciado',
            'resume_id' => $resume->id,
            'job_posting_id' => $jobPosting->id,
        ]);
});

test('valida oferta existente al analizar CV', function () {
    $resume = Resume::factory()->create();

    $response = $this->postJson("/api/resumes/{$resume->id}/analyze", [
        'job_posting_id' => 99999,
    ]);

    $response->assertStatus(422)
        ->assertJsonValidationErrors(['job_posting_id']);
});

test('puede marcar/desmarcar CV como seleccionado', function () {
    $resume = Resume::factory()->create(['is_selected' => false]);

    $response = $this->postJson("/api/resumes/{$resume->id}/toggle-selection");

    $response->assertStatus(200);
    expect($response->json('is_selected'))->toBe(true);

    // Toggle de nuevo
    $response = $this->postJson("/api/resumes/{$resume->id}/toggle-selection");
    expect($response->json('is_selected'))->toBe(false);
});

test('puede descargar un CV', function () {
    $file = UploadedFile::fake()->create('cv.pdf', 100);
    $resume = Resume::factory()->create([
        'file_path' => $file->store('resumes', 'local'),
        'original_filename' => 'cv.pdf',
    ]);

    $response = $this->getJson("/api/resumes/{$resume->id}/download");

    $response->assertStatus(200);
    expect($response->headers->get('Content-Disposition'))
        ->toContain('cv.pdf');
});

test('puede eliminar un CV', function () {
    $file = UploadedFile::fake()->create('cv.pdf', 100);
    $resume = Resume::factory()->create([
        'file_path' => $file->store('resumes', 'local'),
    ]);

    $response = $this->deleteJson("/api/resumes/{$resume->id}");

    $response->assertStatus(200)
        ->assertJson(['message' => 'CV eliminado']);

    $this->assertDatabaseMissing('resumes', ['id' => $resume->id]);
});

test('requiere autenticación para acceder a CVs', function () {
    Sanctum::actingAs(null);

    $response = $this->getJson('/api/resumes');

    $response->assertStatus(401);
});

