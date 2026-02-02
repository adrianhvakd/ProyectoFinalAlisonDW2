<div>
    <style>
        .form-section {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 0.5rem;
            padding: 1.5rem;
            margin-bottom: 2rem;
        }

        .form-group {
            margin-bottom: 1rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: #333;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 0.5rem;
            border: 1px solid #d1d5db;
            border-radius: 0.375rem;
            font-size: 0.9rem;
            font-family: inherit;
        }

        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }

        .btn-group {
            display: flex;
            gap: 0.5rem;
            margin-bottom: 2rem;
        }

        .btn {
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 0.375rem;
            cursor: pointer;
            font-size: 0.9rem;
            transition: all 0.2s;
        }

        .btn-primary {
            background: #dc2626;
            color: white;
        }

        .btn-primary:hover {
            background: #b91c1c;
        }

        .btn-secondary {
            background: #6b7280;
            color: white;
        }

        .btn-secondary:hover {
            background: #4b5563;
        }

        .btn-danger {
            background: #ef4444;
            color: white;
        }

        .btn-danger:hover {
            background: #dc2626;
        }

        .table-responsive {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 2rem;
        }

        th {
            background: #f9fafb;
            padding: 1rem;
            text-align: left;
            border-bottom: 2px solid #e5e7eb;
            font-weight: 600;
            color: #1f2937;
        }

        td {
            padding: 1rem;
            border-bottom: 1px solid #e5e7eb;
        }

        tr:hover {
            background: #f9fafb;
        }

        .search-box {
            display: flex;
            gap: 0.5rem;
            margin-bottom: 2rem;
        }

        .search-box input {
            flex: 1;
            padding: 0.5rem;
            border: 1px solid #d1d5db;
            border-radius: 0.375rem;
        }

        .badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 0.25rem;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .badge-active {
            background: #d1fae5;
            color: #065f46;
        }

        .badge-inactive {
            background: #fee2e2;
            color: #991b1b;
        }

        .alert {
            padding: 1rem;
            border-radius: 0.375rem;
            margin-bottom: 1rem;
        }

        .alert-success {
            background: #d1fae5;
            color: #065f46;
            border: 1px solid #6ee7b7;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fca5a5;
        }
    </style>

    @if (session()->has('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session()->has('error'))
        <div class="alert alert-error">
            {{ session('error') }}
        </div>
    @endif

    @if ($isCreating || $isEditing)
        <div class="form-section">
            <h2>{{ $isCreating ? 'Nuevo Documento' : 'Editar Documento' }}</h2>
            
            <form wire:submit.prevent="save">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label>Título *</label>
                        <input type="text" wire:model="title" required>
                        @error('title') <span class="text-red-600">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label>Slug *</label>
                        <input type="text" wire:model="slug" required>
                        @error('slug') <span class="text-red-600">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label>Categoría *</label>
                        <select wire:model="category" required>
                            <option value="">Selecciona una categoría</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat }}">{{ $cat }}</option>
                            @endforeach
                        </select>
                        @error('category') <span class="text-red-600">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label>Versión *</label>
                        <input type="text" wire:model="version" required>
                        @error('version') <span class="text-red-600">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label>Precio *</label>
                        <input type="number" step="0.01" wire:model="price" required>
                        @error('price') <span class="text-red-600">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label>Tamaño de archivo (bytes)</label>
                        <input type="number" wire:model="file_size">
                        @error('file_size') <span class="text-red-600">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label>Descripción</label>
                    <textarea wire:model="description"></textarea>
                    @error('description') <span class="text-red-600">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label>Ruta del archivo *</label>
                    <input type="text" wire:model="file_path" required placeholder="documents/ISO27001-2022.pdf">
                    @error('file_path') <span class="text-red-600">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label>
                        <input type="checkbox" wire:model="is_active"> Activo
                    </label>
                </div>

                <div class="btn-group">
                    <button type="submit" class="btn btn-primary">
                        {{ $isCreating ? 'Crear' : 'Actualizar' }} Documento
                    </button>
                    <button type="button" wire:click="cancel" class="btn btn-secondary">
                        Cancelar
                    </button>
                </div>
            </form>
        </div>
    @else
        <div class="search-box">
            <input type="text" wire:model.debounce-300ms="search" placeholder="Buscar documentos...">
            <button wire:click="openCreate" class="btn btn-primary">
                ➕ Nuevo Documento
            </button>
        </div>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Título</th>
                        <th>Categoría</th>
                        <th>Versión</th>
                        <th>Precio</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($documents as $document)
                        <tr>
                            <td><strong>{{ $document->title }}</strong></td>
                            <td>{{ $document->category }}</td>
                            <td>{{ $document->version }}</td>
                            <td>${{ number_format($document->price, 2) }}</td>
                            <td>
                                <span class="badge {{ $document->is_active ? 'badge-active' : 'badge-inactive' }}">
                                    {{ $document->is_active ? 'Activo' : 'Inactivo' }}
                                </span>
                            </td>
                            <td>
                                <button wire:click="edit({{ $document->id }})" class="btn btn-primary" style="padding: 0.25rem 0.5rem; font-size: 0.8rem;">
                                    ✏️ Editar
                                </button>
                                <button wire:click="delete({{ $document->id }})" onclick="return confirm('¿Eliminar este documento?')" class="btn btn-danger" style="padding: 0.25rem 0.5rem; font-size: 0.8rem;">
                                    🗑️ Eliminar
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; color: #999;">
                                No hay documentos
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="display: flex; justify-content: center; gap: 0.5rem;">
            {{ $documents->links('pagination::simple-tailwind') }}
        </div>
    @endif
</div>
