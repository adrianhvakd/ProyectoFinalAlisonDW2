<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\DocumentAccess;
use App\Models\User;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class DocumentController extends Controller
{
    /**
     * Mostrar catálogo de documentos
     */
    public function catalog(): View
    {
        return view('documents.catalog');
    }

    /**
     * Mostrar detalles de un documento
     */
    public function show(Document $document): View | Response
    {
        // Verificar si el usuario tiene acceso
        if (!auth()->user()->hasAccessToDocument($document)) {
            abort(403, 'No tienes acceso a este documento');
        }

        return view('documents.show', compact('document'));
    }

    /**
     * Descargar documento
     */
    public function download(Document $document)
    {
        // Verificar acceso
        if (!auth()->user()->hasAccessToDocument($document)) {
            abort(403);
        }

        // Registrar descarga en auditoría
        \App\Models\AuditLog::record(
            \App\Models\AuditLog::ACTION_DOWNLOAD,
            'Document',
            $document->id,
            ['file' => $document->title],
            auth()->id()
        );

        return response()->download(
            storage_path('app/' . $document->file_path),
            $document->slug . '.pdf'
        );
    }

    /**
     * Mostrar página de compra de un documento
     */
    public function purchase(Document $document): View
    {
        // Si ya tiene acceso, redirigir
        if (auth()->user()->hasAccessToDocument($document)) {
            return redirect()->route('documents.show', $document)
                           ->with('info', 'Ya tienes acceso a este documento');
        }

        return view('documents.purchase', compact('document'));
    }

    /**
     * Mostrar documentos comprados por el usuario
     */
    public function myDocuments(): View
    {
        $purchases = auth()->user()
            ->purchases()
            ->where('status', 'approved')
            ->with('document')
            ->orderBy('purchased_at', 'desc')
            ->paginate();

        return view('documents.my-documents', compact('purchases'));
    }
}
