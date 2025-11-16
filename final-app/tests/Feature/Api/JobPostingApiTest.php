<?php

use App\Models\JobPosting;
use App\Models\Resume;
use App\Models\ResumeAnalysis;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
    Sanctum::actingAs($this->user);
});

test('puede listar ofertas de trabajo', function () {
    JobPosting::factory()->count(5)->create(['user_id' => $this->user->id]);

    $response = $this->getJson('/api/job-postings');

    $response->assertStatus(200)
        ->assertJsonStructure([
            'data' => [
                '*' => ['id', 'title', 'description', 'created_at']
            ]
        ]);

    expect($response->json('data'))->toHaveCount(5);
});

test('puede filtrar ofertas activas', function () {
    JobPosting::factory()->count(3)->create([
        'user_id' => $this->user->id,
        'is_active' => true,
    ]);
    JobPosting::factory()->count(2)->create([
        'user_id' => $this->user->id,
        'is_active' => false,
    ]);

    $response = $this->getJson('/api/job-postings?active=true');

    $response->assertStatus(200);
    expect($response->json('data'))->toHaveCount(3);
});

test('puede crear una oferta de trabajo', function () {
    $response = $this->postJson('/api/job-postings', [
        'title' => 'Desarrollador Full Stack',
        'description' => 'Buscamos desarrollador con experiencia en Laravel y React',
        'department' => 'Tecnología',
        'location' => 'Lima, Perú',
        'employment_type' => 'full-time',
        'required_skills' => ['Laravel', 'React', 'MySQL'],
        'preferred_skills' => ['Docker', 'AWS'],
        'min_experience_years' => 3,
        'education_level' => 'Universitario',
        'salary_min' => 5000,
        'salary_max' => 8000,
        'closing_date' => now()->addDays(30)->format('Y-m-d'),
    ]);

    $response->assertStatus(201)
        ->assertJsonStructure([
            'id',
            'title',
            'description',
            'required_skills',
            'preferred_skills',
            'user_id',
        ]);

    expect($response->json('title'))->toBe('Desarrollador Full Stack');
    expect($response->json('user_id'))->toBe($this->user->id);
    expect($response->json('required_skills'))->toBeArray();
});

test('valida campos requeridos al crear oferta', function () {
    $response = $this->postJson('/api/job-postings', []);

    $response->assertStatus(422)
        ->assertJsonValidationErrors(['title', 'description', 'required_skills']);
});

test('valida formato de skills', function () {
    $response = $this->postJson('/api/job-postings', [
        'title' => 'Desarrollador',
        'description' => 'Descripción',
        'required_skills' => 'no es array', // Debe ser array
    ]);

    $response->assertStatus(422)
        ->assertJsonValidationErrors(['required_skills']);
});

test('valida tipo de empleo válido', function () {
    $response = $this->postJson('/api/job-postings', [
        'title' => 'Desarrollador',
        'description' => 'Descripción',
        'required_skills' => ['Laravel'],
        'employment_type' => 'invalid-type',
    ]);

    $response->assertStatus(422)
        ->assertJsonValidationErrors(['employment_type']);
});

test('valida que salary_max sea mayor o igual a salary_min', function () {
    $response = $this->postJson('/api/job-postings', [
        'title' => 'Desarrollador',
        'description' => 'Descripción',
        'required_skills' => ['Laravel'],
        'salary_min' => 8000,
        'salary_max' => 5000, // Menor que min
    ]);

    $response->assertStatus(422)
        ->assertJsonValidationErrors(['salary_max']);
});

test('puede ver una oferta específica', function () {
    $jobPosting = JobPosting::factory()->create(['user_id' => $this->user->id]);

    $response = $this->getJson("/api/job-postings/{$jobPosting->id}");

    $response->assertStatus(200)
        ->assertJson([
            'id' => $jobPosting->id,
            'title' => $jobPosting->title,
        ])
        ->assertJsonStructure(['resume_analyses']);
});

test('puede actualizar una oferta', function () {
    $jobPosting = JobPosting::factory()->create(['user_id' => $this->user->id]);

    $response = $this->putJson("/api/job-postings/{$jobPosting->id}", [
        'title' => 'Título Actualizado',
        'description' => $jobPosting->description,
        'required_skills' => $jobPosting->required_skills,
    ]);

    $response->assertStatus(200);
    expect($response->json('title'))->toBe('Título Actualizado');
});

test('no puede actualizar oferta de otro usuario', function () {
    $otherUser = User::factory()->create();
    $jobPosting = JobPosting::factory()->create(['user_id' => $otherUser->id]);

    $response = $this->putJson("/api/job-postings/{$jobPosting->id}", [
        'title' => 'Título Actualizado',
    ]);

    $response->assertStatus(403);
});

test('puede eliminar una oferta', function () {
    $jobPosting = JobPosting::factory()->create(['user_id' => $this->user->id]);

    $response = $this->deleteJson("/api/job-postings/{$jobPosting->id}");

    $response->assertStatus(200)
        ->assertJson(['message' => 'Oferta eliminada']);

    $this->assertDatabaseMissing('job_postings', ['id' => $jobPosting->id]);
});

test('no puede eliminar oferta de otro usuario', function () {
    $otherUser = User::factory()->create();
    $jobPosting = JobPosting::factory()->create(['user_id' => $otherUser->id]);

    $response = $this->deleteJson("/api/job-postings/{$jobPosting->id}");

    $response->assertStatus(403);
});

test('puede obtener mejores candidatos para una oferta', function () {
    $jobPosting = JobPosting::factory()->create(['user_id' => $this->user->id]);
    $resume1 = Resume::factory()->create();
    $resume2 = Resume::factory()->create();
    $resume3 = Resume::factory()->create();

    // Crear análisis con diferentes scores
    ResumeAnalysis::factory()->create([
        'job_posting_id' => $jobPosting->id,
        'resume_id' => $resume1->id,
        'status' => 'completed',
        'overall_score' => 95,
    ]);
    ResumeAnalysis::factory()->create([
        'job_posting_id' => $jobPosting->id,
        'resume_id' => $resume2->id,
        'status' => 'completed',
        'overall_score' => 85,
    ]);
    ResumeAnalysis::factory()->create([
        'job_posting_id' => $jobPosting->id,
        'resume_id' => $resume3->id,
        'status' => 'completed',
        'overall_score' => 75,
    ]);

    $response = $this->getJson("/api/job-postings/{$jobPosting->id}/top-candidates");

    $response->assertStatus(200)
        ->assertJsonStructure([
            '*' => ['id', 'overall_score', 'resume']
        ]);

    $candidates = $response->json();
    expect($candidates)->toHaveCount(3);
    // Verificar que están ordenados por score descendente
    expect($candidates[0]['overall_score'])->toBeGreaterThanOrEqual($candidates[1]['overall_score']);
});

test('requiere autenticación para acceder a ofertas', function () {
    Sanctum::actingAs(null);

    $response = $this->getJson('/api/job-postings');

    $response->assertStatus(401);
});

