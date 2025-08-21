<?php

namespace App\Livewire;

use App\Models\ProductModel;
use App\Models\CategoryModel;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\On;

class ProductList extends Component
{
    use WithPagination;

    public $search = '';
    public $categoryFilter = '';
    public $showModal = false;
    public $editingProduct = null;
    
    // Propriedades do formulário
    public $category_id = '';
    public $product_code = '';
    public $name_product = '';
    public $brand = '';
    public $purchase_price = '';
    public $selling_price = '';
    public $discount = '';
    public $stock = '';

    protected $queryString = [
        'search' => ['except' => ''],
        'categoryFilter' => ['except' => ''],
    ];

    public function mount()
    {
        $this->resetForm();
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedCategoryFilter()
    {
        $this->resetPage();
    }

    public function openModal()
    {
        $this->showModal = true;
        $this->resetForm();
        $this->editingProduct = null;
    }

    public function editProduct($productId)
    {
        $product = ProductModel::findOrFail($productId);
        $this->editingProduct = $product;
        $this->category_id = $product->category_id;
        $this->product_code = $product->product_code;
        $this->name_product = $product->name_product;
        $this->brand = $product->brand;
        $this->purchase_price = $product->purchase_price;
        $this->selling_price = $product->selling_price;
        $this->discount = $product->discount;
        $this->stock = $product->stock;
        $this->showModal = true;
    }

    public function saveProduct()
    {
        $rules = [
            'category_id' => 'required|exists:category,id',
            'product_code' => 'required|string|max:255',
            'name_product' => 'required|string|max:255',
            'brand' => 'required|string|max:255',
            'purchase_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'discount' => 'required|numeric|min:0|max:100',
            'stock' => 'required|integer|min:0',
        ];

        if ($this->editingProduct) {
            $rules['product_code'] .= '|unique:product,product_code,' . $this->editingProduct->id;
        } else {
            $rules['product_code'] .= '|unique:product,product_code';
        }

        $this->validate($rules);

        $data = [
            'category_id' => $this->category_id,
            'product_code' => $this->product_code,
            'name_product' => $this->name_product,
            'brand' => $this->brand,
            'purchase_price' => $this->purchase_price,
            'selling_price' => $this->selling_price,
            'discount' => $this->discount,
            'stock' => $this->stock,
            'tenant_id' => auth()->id(),
        ];

        if ($this->editingProduct) {
            $this->editingProduct->update($data);
            session()->flash('message', 'Produto atualizado com sucesso!');
        } else {
            ProductModel::create($data);
            session()->flash('message', 'Produto criado com sucesso!');
        }

        $this->closeModal();
        $this->dispatch('product-saved');
    }

    public function deleteProduct($productId)
    {
        $product = ProductModel::findOrFail($productId);
        $product->delete();
        session()->flash('message', 'Produto excluído com sucesso!');
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetForm();
        $this->editingProduct = null;
    }

    private function resetForm()
    {
        $this->category_id = '';
        $this->product_code = '';
        $this->name_product = '';
        $this->brand = '';
        $this->purchase_price = '';
        $this->selling_price = '';
        $this->discount = '';
        $this->stock = '';
    }

    public function render()
    {
        $query = ProductModel::with('category');

        if ($this->search) {
            $query->where(function($q) {
                $q->where('name_product', 'like', '%' . $this->search . '%')
                  ->orWhere('product_code', 'like', '%' . $this->search . '%')
                  ->orWhere('brand', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->categoryFilter) {
            $query->where('category_id', $this->categoryFilter);
        }

        $products = $query->paginate(10);
        $categories = CategoryModel::all();

        return view('livewire.product-list', [
            'products' => $products,
            'categories' => $categories,
        ]);
    }
}