<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessDocumentJob;
use App\Models\Document;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DocumentController extends Controller
{

    /**
     * Listar documentos del usuario autenticado
     */
    public function index(Request $request): JsonResponse
    {
        $documents = Document::where('user_id', $request->user()->id)
            ->latest()
            ->paginate(20);

        return response()->json($documents);
    }

    /**
     * Subir un nuevo documento
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'file' => 'required|file|max:10240', // 10MB máximo
            'title' => 'required|string|max:255',
            'document_type' => 'nullable|string',
            'description' => 'nullable|string',
        ]);

        $file = $request->file('file');
        $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs('documents', $filename, 'local');

        $document = Document::create([
            'user_id' => $request->user()->id,
            'title' => $validated['title'],
            'original_filename' => $file->getClientOriginalName(),
            'stored_filename' => $filename,
            'file_path' => $path,
            'mime_type' => $file->getMimeType(),
            'file_size' => $file->getSize(),
            'document_type' => $validated['document_type'] ?? null,
            'description' => $validated['description'] ?? null,
        ]);

        // Procesar documento con ML en segundo plano
        ProcessDocumentJob::dispatch($document);

        return response()->json($document, 201);
    }

    /**
     * Mostrar un documento específico
     */
    public function show(Request $request, Document $document): JsonResponse
    {
        if ($document->user_id !== $request->user()->id) {
            return response()->json(['message' => 'No autorizado'], 403);
        }

        $document->load('analyses');

        return response()->json($document);
    }

    /**
     * Descargar un documento
     */
    public function download(Request $request, Document $document)
    {
        if ($document->user_id !== $request->user()->id) {
            return response()->json(['message' => 'No autorizado'], 403);
        }

        if (!Storage::disk('local')->exists($document->file_path)) {
            return response()->json(['message' => 'Archivo no encontrado'], 404);
        }

        return Storage::disk('local')->download(
            $document->file_path,
            $document->original_filename
        );
    }

    /**
     * Eliminar un documento
     */
    public function destroy(Request $request, Document $document): JsonResponse
    {
        if ($document->user_id !== $request->user()->id) {
            return response()->json(['message' => 'No autorizado'], 403);
        }

        Storage::disk('local')->delete($document->file_path);
        $document->delete();

        return response()->json(['message' => 'Documento eliminado']);
    }
}

