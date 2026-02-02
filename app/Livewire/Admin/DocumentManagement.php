<?php

namespace App\Livewire\Admin;

use App\Models\Document;
use Livewire\Component;
use Livewire\WithPagination;

class DocumentManagement extends Component
{
    use WithPagination;

    public $search = '';
    public $isEditing = false;
    public $isCreating = false;
    public $documentId = null;

    public $title = '';
    public $slug = '';
    public $description = '';
    public $category = '';
    public $version = '';
    public $price = '';
    public $file_path = '';
    public $file_size = '';
    public $is_active = true;

    protected $rules = [
        'title' => 'required|min:3',
        'slug' => 'required|unique:documents,slug',
        'description' => 'nullable|string',
        'category' => 'required|string',
        'version' => 'required|string',
        'price' => 'required|numeric|min:0',
        'file_path' => 'required|string',
        'file_size' => 'nullable|numeric',
        'is_active' => 'boolean',
    ];

    /**
     * Abrir formulario de creación
     */
    public function openCreate()
    {
        $this->resetFields();
        $this->isCreating = true;
        $this->isEditing = false;
    }

    /**
     * Editar documento
     */
    public function edit(Document $document)
    {
        $this->documentId = $document->id;
        $this->title = $document->title;
        $this->slug = $document->slug;
        $this->description = $document->description;
        $this->category = $document->category;
        $this->version = $document->version;
        $this->price = $document->price;
        $this->file_path = $document->file_path;
        $this->file_size = $document->file_size;
        $this->is_active = $document->is_active;
        
        $this->isEditing = true;
        $this->isCreating = false;
    }

    /**
     * Guardar documento
     */
    public function save()
    {
        if ($this->isCreating) {
            $this->validate();
            
            Document::create([
                'title' => $this->title,
                'slug' => $this->slug,
                'description' => $this->description,
                'category' => $this->category,
                'version' => $this->version,
                'price' => $this->price,
                'file_path' => $this->file_path,
                'file_size' => $this->file_size,
                'published_at' => now(),
                'is_active' => $this->is_active,
            ]);
            
            session()->flash('success', 'Documento creado exitosamente.');
        } else {
            $rules = $this->rules;
            $rules['slug'] = 'required|unique:documents,slug,' . $this->documentId;
            
            $this->validate($rules);
            
            $document = Document::find($this->documentId);
            $document->update([
                'title' => $this->title,
                'slug' => $this->slug,
                'description' => $this->description,
                'category' => $this->category,
                'version' => $this->version,
                'price' => $this->price,
                'file_path' => $this->file_path,
                'file_size' => $this->file_size,
                'is_active' => $this->is_active,
            ]);
            
            session()->flash('success', 'Documento actualizado exitosamente.');
        }
        
        $this->resetFields();
    }

    /**
     * Eliminar documento
     */
    public function delete(Document $document)
    {
        $document->delete();
        session()->flash('success', 'Documento eliminado exitosamente.');
    }

    /**
     * Cancelar edición
     */
    public function cancel()
    {
        $this->resetFields();
    }

    /**
     * Limpiar campos
     */
    private function resetFields()
    {
        $this->title = '';
        $this->slug = '';
        $this->description = '';
        $this->category = '';
        $this->version = '';
        $this->price = '';
        $this->file_path = '';
        $this->file_size = '';
        $this->is_active = true;
        $this->documentId = null;
        $this->isEditing = false;
        $this->isCreating = false;
        $this->resetPage();
    }

    /**
     * Renderizar componente
     */
    public function render()
    {
        $documents = Document::query()
            ->when($this->search, function ($query) {
                return $query->where('title', 'like', "%{$this->search}%")
                            ->orWhere('category', 'like', "%{$this->search}%");
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('livewire.admin.document-management', [
            'documents' => $documents,
            'categories' => Document::distinct()->pluck('category')->sort(),
        ]);
    }
}
