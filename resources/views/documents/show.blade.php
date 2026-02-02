@extends('layouts.app')

@section('content')
<style>
    .document-viewer {
        max-width: 1200px;
        margin: 0 auto;
    }

    .document-header {
        background: #f9fafb;
        padding: 2rem;
        border-radius: 0.5rem;
        margin-bottom: 2rem;
        display: grid;
        grid-template-columns: 1fr auto;
        gap: 2rem;
    }

    .document-info h1 {
        margin-bottom: 0.5rem;
    }

    .document-info .meta {
        color: #666;
        font-size: 0.95rem;
    }

    .document-info .meta span {
        display: inline-block;
        margin-right: 1.5rem;
        margin-bottom: 0.5rem;
    }

    .document-actions {
        display: flex;
        gap: 0.5rem;
        flex-direction: column;
    }

    .btn {
        display: inline-block;
        padding: 0.75rem 1.5rem;
        background: #1e40af;
        color: white;
        border: none;
        border-radius: 0.375rem;
        text-decoration: none;
        cursor: pointer;
        font-size: 0.95rem;
        text-align: center;
    }

    .btn:hover {
        background: #b91c1c;
    }

    .btn-secondary {
        background: #1e40af;
    }

    .btn-secondary:hover {
        background: #1e3a8a;
    }

    .pdf-viewer {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 0.5rem;
        min-height: 600px;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2rem;
    }

    .pdf-placeholder {
        text-align: center;
    }

    .pdf-placeholder-icon {
        font-size: 4rem;
        margin-bottom: 1rem;
    }

    .pdf-placeholder p {
        color: #666;
        margin-bottom: 1.5rem;
    }

    .back-link {
        color: #1e40af;
        text-decoration: none;
        margin-bottom: 1rem;
        display: inline-block;
    }

    .back-link:hover {
        text-decoration: underline;
    }
</style>

<div class="document-viewer">
    <a href="{{ route('documents.my') }}" class="back-link">← Volver a mis documentos</a>

    <div class="document-header">
        <div class="document-info">
            <h1>{{ $document->title }}</h1>
            <div class="meta">
                <span>{{ $document->category }}</span>
                <span>v{{ $document->version }}</span>
                <span>{{ $document->updated_at->format('d/m/Y') }}</span>
            </div>
            <p style="margin-top: 1rem; color: #555;">
                {{ $document->description }}
            </p>
        </div>
        <div class="document-actions">
            <a href="{{ route('documents.download', $document) }}" class="btn">📥 Descargar PDF</a>
            <a href="{{ route('documents.catalog') }}" class="btn btn-secondary">📚 Más documentos</a>
        </div>
    </div>

    <div class="pdf-viewer">
        <div class="pdf-placeholder">
            <div class="pdf-placeholder-icon">📄</div>
            <h3>Visualizador de PDF</h3>
            <p>Para ver el contenido completo, descarga el documento</p>
            <a href="{{ route('documents.download', $document) }}" class="btn">Descargar Ahora</a>
        </div>
    </div>

    <div style="margin-top: 2rem; background: #dbeafe; border-left: 4px solid #1e40af; padding: 1rem; border-radius: 0.375rem;">
        <strong>ℹ️ Información de Acceso</strong>
        <p style="margin-top: 0.5rem; font-size: 0.9rem;">
            Tienes acceso permanente a este documento. Puedes descargarlo en cualquier momento desde tu biblioteca.
        </p>
    </div>
</div>
@endsection
