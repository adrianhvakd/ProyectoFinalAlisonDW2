<?php

namespace App\Livewire;

use App\Models\Document;
use Livewire\Component;
use Livewire\WithPagination;

class DocumentCatalog extends Component
{
    use WithPagination;

    public $search = '';
    public $category = '';
    public $perPage = 12;

    protected $queryString = ['search', 'category'];

    /**
     * Obtener las categorías disponibles
     */
    public function getCategories()
    {
        return Document::active()
            ->distinct()
            ->pluck('category')
            ->sort();
    }

    /**
     * Limpiar filtros
     */
    public function clearFilters()
    {
        $this->search = '';
        $this->category = '';
        $this->resetPage();
    }

    /**
     * Renderizar componente
     */
    public function render()
    {
        $documents = Document::active()
            ->when($this->search, function ($query) {
                return $query->search($this->search);
            })
            ->when($this->category, function ($query) {
                return $query->byCategory($this->category);
            })
            ->orderBy('published_at', 'desc')
            ->paginate($this->perPage);

        return view('livewire.document-catalog', [
            'documents' => $documents,
            'categories' => $this->getCategories(),
        ]);
    }
}
