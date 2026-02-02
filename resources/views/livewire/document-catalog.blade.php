<div>
    <style>
        .catalog-layout {
            display: grid;
            grid-template-columns: 250px 1fr;
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .filter-sidebar {
            background: #f9fafb;
            border-radius: 0.5rem;
            padding: 1.5rem;
            height: fit-content;
            position: sticky;
            top: 1rem;
        }

        .filter-sidebar h3 {
            margin: 0 0 1rem 0;
            font-size: 1.1rem;
        }

        .filter-group {
            margin-bottom: 1rem;
        }

        .filter-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
            color: #333;
            font-weight: 500;
        }

        .filter-group input,
        .filter-group select {
            width: 100%;
            padding: 0.5rem;
            border: 1px solid #d1d5db;
            border-radius: 0.375rem;
            font-size: 0.9rem;
        }

        .clear-btn {
            width: 100%;
            padding: 0.75rem;
            background: #6b7280;
            color: white;
            border: none;
            border-radius: 0.375rem;
            cursor: pointer;
            font-size: 0.9rem;
            margin-top: 1rem;
        }

        .clear-btn:hover {
            background: #4b5563;
        }

        .documents-section {
            flex: 1;
        }

        .documents-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .document-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 0.5rem;
            overflow: hidden;
            transition: all 0.3s;
        }

        .document-card:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            border-color: #1e40af;
        }

        .card-body {
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .card-title {
            font-weight: bold;
            font-size: 1.1rem;
            margin-bottom: 0.5rem;
            color: #1f2937;
        }

        .card-meta {
            font-size: 0.85rem;
            color: #9ca3af;
            margin-bottom: 1rem;
        }

        .card-description {
            font-size: 0.9rem;
            color: #666;
            margin-bottom: 1rem;
            flex: 1;
        }

        .card-price {
            font-size: 1.3rem;
            font-weight: bold;
            color: #dc2626;
            margin-bottom: 1rem;
        }

        .card-status {
            display: inline-block;
            padding: 0.35rem 0.75rem;
            border-radius: 0.25rem;
            font-size: 0.8rem;
            font-weight: 500;
            margin-bottom: 1rem;
        }

        .status-locked {
            background: #fee2e2;
            color: #991b1b;
        }

        .status-purchased {
            background: #d1fae5;
            color: #065f46;
        }

        .card-actions {
            display: flex;
            gap: 0.5rem;
            flex-direction: column;
        }

        .btn {
            display: inline-block;
            padding: 0.5rem 1rem;
            background: #dc2626;
            color: white;
            border: none;
            border-radius: 0.375rem;
            text-decoration: none;
            cursor: pointer;
            font-size: 0.9rem;
            text-align: center;
            transition: all 0.3s;
        }

        .btn:hover {
            background: #b91c1c;
        }

        .btn-secondary {
            background: #6b7280;
        }

        .btn-secondary:hover {
            background: #4b5563;
        }

        .pagination {
            margin-top: 2rem;
            display: flex;
            justify-content: center;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .pagination a, .pagination span {
            padding: 0.5rem 1rem;
            border: 1px solid #d1d5db;
            border-radius: 0.375rem;
            text-decoration: none;
            color: #333;
        }

        .pagination a:hover {
            background: #f3f4f6;
        }

        .pagination .active {
            background: #dc2626;
            color: white;
            border-color: #dc2626;
        }

        .empty-state {
            grid-column: 1 / -1;
            padding: 2rem;
            text-align: center;
            color: #999;
        }
    </style>

    <div class="catalog-layout">
        <!-- Sidebar de Filtros -->
        <aside class="filter-sidebar">
            <h3>Filtros</h3>

            <div class="filter-group">
                <label>Buscar</label>
                <input type="text" wire:model.live="search" placeholder="Nombre, categoría...">
            </div>

            <div class="filter-group">
                <label>Categoría</label>
                <select wire:model.live="category">
                    <option value="">Todas las categorías</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}">{{ $cat }}</option>
                    @endforeach
                </select>
            </div>

            <button wire:click="clearFilters" class="clear-btn">Limpiar filtros</button>
        </aside>

        <!-- Sección de Documentos -->
        <div class="documents-section">
            <h1 style="margin-top: 0;">Catálogo de Documentos</h1>
            <p style="color: #666; margin-bottom: 2rem;">Explora nuestro catálogo completo de normas ISO y estándares internacionales</p>

            <div class="documents-grid">
                @forelse($documents as $document)
                    <div class="document-card">
                        <div class="card-body">
                            <div class="card-title">{{ $document->title }}</div>
                            <div class="card-meta">{{ $document->category }} - v{{ $document->version }}</div>
                            
                            <p class="card-description">
                                {{ Str::limit($document->description, 100) }}
                            </p>

                            <div class="card-price">${{ number_format($document->price, 2) }}</div>

                            @auth
                                @if(auth()->user()->hasAccessToDocument($document))
                                    <div class="card-status status-purchased">✓ Acceso disponible</div>
                                    <div class="card-actions">
                                        <a href="{{ route('documents.show', $document) }}" class="btn">Ver Documento</a>
                                        <a href="{{ route('documents.download', $document) }}" class="btn btn-secondary">Descargar</a>
                                    </div>
                                @else
                                    <div class="card-status status-locked">Sin acceso</div>
                                    <a href="{{ route('documents.purchase', $document) }}" class="btn">Comprar acceso</a>
                                @endif
                            @else
                                <div class="card-status status-locked">Requiere login</div>
                                <a href="{{ route('login') }}" class="btn">Iniciar sesión</a>
                            @endauth
                        </div>
                    </div>
                @empty
                    <div class="empty-state">
                        <p style="font-size: 1.1rem;">No se encontraron documentos</p>
                    </div>
                @endforelse
            </div>

            @if($documents->hasPages())
                <div class="pagination">
                    {{ $documents->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
