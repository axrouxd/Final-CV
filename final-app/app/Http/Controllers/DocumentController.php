<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DocumentController extends Controller
{
    /**
     * Mostrar página de documentos
     */
    public function index(Request $request): Response
    {
        $documents = Document::where('user_id', $request->user()->id)
            ->with('analyses')
            ->latest()
            ->paginate(12);

        return Inertia::render('documents/index', [
            'documents' => $documents,
        ]);
    }
}

