<?php

namespace App\Livewire;

use App\Models\CategoryModel;
use Livewire\Component;
use Livewire\WithPagination;

class CategoryList extends Component
{
    use WithPagination;

    public $search = '';
    public $showModal = false;
    public $editingCategory = null;
    
    // Propriedades do formulário
    public $category_name = '';
    public $description = '';

    protected $queryString = [
        'search' => ['except' => ''],
    ];

    public function mount()
    {
        $this->resetForm();
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function openModal()
    {
        $this->showModal = true;
        $this->resetForm();
        $this->editingCategory = null;
    }

    public function editCategory($categoryId)
    {
        $category = CategoryModel::findOrFail($categoryId);
        $this->editingCategory = $category;
        $this->category_name = $category->category_name;
        $this->description = $category->description ?? '';
        $this->showModal = true;
    }

    public function saveCategory()
    {
        $rules = [
            'category_name' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
        ];

        if ($this->editingCategory) {
            $rules['category_name'] .= '|unique:category,category_name,' . $this->editingCategory->id;
        } else {
            $rules['category_name'] .= '|unique:category,category_name';
        }

        $this->validate($rules);

        $data = [
            'category_name' => $this->category_name,
            'description' => $this->description,
        ];

        if ($this->editingCategory) {
            $this->editingCategory->update($data);
            session()->flash('message', 'Categoria atualizada com sucesso!');
        } else {
            CategoryModel::create($data);
            session()->flash('message', 'Categoria criada com sucesso!');
        }

        $this->closeModal();
    }

    public function deleteCategory($categoryId)
    {
        $category = CategoryModel::findOrFail($categoryId);
        
        // Verificar se há produtos associados
        if ($category->products()->count() > 0) {
            session()->flash('error', 'Não é possível excluir uma categoria que possui produtos associados.');
            return;
        }
        
        $category->delete();
        session()->flash('message', 'Categoria excluída com sucesso!');
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetForm();
        $this->editingCategory = null;
    }

    private function resetForm()
    {
        $this->category_name = '';
        $this->description = '';
    }

    public function render()
    {
        $query = CategoryModel::query();

        if ($this->search) {
            $query->where('category_name', 'like', '%' . $this->search . '%')
                  ->orWhere('description', 'like', '%' . $this->search . '%');
        }

        $categories = $query->withCount('products')->paginate(10);

        return view('livewire.category-list', [
            'categories' => $categories,
        ]);
    }
}