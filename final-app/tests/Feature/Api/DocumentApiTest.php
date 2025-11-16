<?php

use App\Models\Document;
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

test('puede listar documentos del usuario autenticado', function () {
    Document::factory()->count(3)->create(['user_id' => $this->user->id]);
    Document::factory()->count(2)->create(); // Otro usuario

    $response = $this->getJson('/api/documents');

    $response->assertStatus(200)
        ->assertJsonStructure([
            'data' => [
                '*' => ['id', 'title', 'original_filename', 'created_at']
            ]
        ]);

    expect($response->json('data'))->toHaveCount(3);
});

test('puede subir un documento', function () {
    $file = UploadedFile::fake()->create('documento.pdf', 100);

    $response = $this->postJson('/api/documents', [
        'file' => $file,
        'title' => 'Mi Documento',
        'document_type' => 'pdf',
        'description' => 'Descripción del documento',
    ]);

    $response->assertStatus(201)
        ->assertJsonStructure([
            'id',
            'title',
            'original_filename',
            'stored_filename',
            'file_path',
            'mime_type',
            'file_size',
        ]);

    expect($response->json('title'))->toBe('Mi Documento');
    expect($response->json('user_id'))->toBe($this->user->id);

    // Verificar que el archivo se guardó
    Storage::disk('local')->assertExists($response->json('file_path'));
});

test('valida campos requeridos al subir documento', function () {
    $response = $this->postJson('/api/documents', []);

    $response->assertStatus(422)
        ->assertJsonValidationErrors(['file', 'title']);
});

test('valida tamaño máximo del archivo', function () {
    $file = UploadedFile::fake()->create('documento.pdf', 11000); // > 10MB

    $response = $this->postJson('/api/documents', [
        'file' => $file,
        'title' => 'Documento Grande',
    ]);

    $response->assertStatus(422)
        ->assertJsonValidationErrors(['file']);
});

test('puede ver un documento específico', function () {
    $document = Document::factory()->create(['user_id' => $this->user->id]);

    $response = $this->getJson("/api/documents/{$document->id}");

    $response->assertStatus(200)
        ->assertJson([
            'id' => $document->id,
            'title' => $document->title,
        ]);
});

test('no puede ver documento de otro usuario', function () {
    $otherUser = User::factory()->create();
    $document = Document::factory()->create(['user_id' => $otherUser->id]);

    $response = $this->getJson("/api/documents/{$document->id}");

    $response->assertStatus(403);
});

test('puede descargar un documento', function () {
    $file = UploadedFile::fake()->create('documento.pdf', 100);
    $document = Document::factory()->create([
        'user_id' => $this->user->id,
        'file_path' => $file->store('documents', 'local'),
        'original_filename' => 'documento.pdf',
    ]);

    $response = $this->getJson("/api/documents/{$document->id}/download");

    $response->assertStatus(200);
    expect($response->headers->get('Content-Disposition'))
        ->toContain('documento.pdf');
});

test('puede eliminar un documento', function () {
    $file = UploadedFile::fake()->create('documento.pdf', 100);
    $document = Document::factory()->create([
        'user_id' => $this->user->id,
        'file_path' => $file->store('documents', 'local'),
    ]);

    $response = $this->deleteJson("/api/documents/{$document->id}");

    $response->assertStatus(200)
        ->assertJson(['message' => 'Documento eliminado']);

    $this->assertDatabaseMissing('documents', ['id' => $document->id]);
});

test('no puede eliminar documento de otro usuario', function () {
    $otherUser = User::factory()->create();
    $document = Document::factory()->create(['user_id' => $otherUser->id]);

    $response = $this->deleteJson("/api/documents/{$document->id}");

    $response->assertStatus(403);
});

test('requiere autenticación para acceder a documentos', function () {
    Sanctum::actingAs(null);

    $response = $this->getJson('/api/documents');

    $response->assertStatus(401);
});

