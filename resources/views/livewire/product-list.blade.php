<div>
    <!-- Flash Messages -->
    @if (session()->has('message'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('message') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Search and Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-4">
                    <label for="search" class="form-label">Buscar</label>
                    <input wire:model.live="search" type="text" class="form-control" id="search" placeholder="Buscar produtos...">
                </div>
                <div class="col-md-4">
                    <label for="categoryFilter" class="form-label">Filtrar por Categoria</label>
                    <select wire:model.live="categoryFilter" class="form-control" id="categoryFilter">
                        <option value="">Todas as categorias</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->category_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button wire:click="openModal" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Adicionar Produto
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Products Table -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Lista de Produtos</h3>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Categoria</th>
                            <th>Código</th>
                            <th>Nome do Produto</th>
                            <th>Marca</th>
                            <th>Preço de Compra</th>
                            <th>Preço de Venda</th>
                            <th>Desconto</th>
                            <th>Estoque</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($products as $product)
                            <tr>
                                <td>{{ $product->id }}</td>
                                <td>{{ $product->category->category_name ?? 'N/A' }}</td>
                                <td>{{ $product->product_code }}</td>
                                <td>{{ $product->name_product }}</td>
                                <td>{{ $product->brand }}</td>
                                <td>R$ {{ number_format($product->purchase_price, 2, ',', '.') }}</td>
                                <td>R$ {{ number_format($product->selling_price, 2, ',', '.') }}</td>
                                <td>{{ $product->discount }}%</td>
                                <td>
                                    <span class="badge {{ $product->stock > 10 ? 'bg-success' : ($product->stock > 0 ? 'bg-warning' : 'bg-danger') }}">
                                        {{ $product->stock }}
                                    </span>
                                </td>
                                <td>
                                    <button wire:click="editProduct({{ $product->id }})" class="btn btn-sm btn-info">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button wire:click="deleteProduct({{ $product->id }})" 
                                            wire:confirm="Tem certeza que deseja excluir este produto?"
                                            class="btn btn-sm btn-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center">Nenhum produto encontrado.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center">
                {{ $products->links() }}
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" wire:ignore.self id="productModal" tabindex="-1" aria-labelledby="productModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="productModalLabel">
                        {{ $editingProduct ? 'Editar Produto' : 'Adicionar Produto' }}
                    </h5>
                    <button type="button" class="btn-close" wire:click="closeModal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form wire:submit.prevent="saveProduct">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="category_id" class="form-label">Categoria *</label>
                                    <select wire:model="category_id" class="form-control @error('category_id') is-invalid @enderror" id="category_id" required>
                                        <option value="">Selecione uma Categoria</option>
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}">{{ $category->category_name }}</option>
                                        @endforeach
                                    </select>
                                    @error('category_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="product_code" class="form-label">Código do Produto *</label>
                                    <input wire:model="product_code" type="text" class="form-control @error('product_code') is-invalid @enderror" id="product_code" required>
                                    @error('product_code')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-8">
                                <div class="mb-3">
                                    <label for="name_product" class="form-label">Nome do Produto *</label>
                                    <input wire:model="name_product" type="text" class="form-control @error('name_product') is-invalid @enderror" id="name_product" required>
                                    @error('name_product')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="brand" class="form-label">Marca *</label>
                                    <input wire:model="brand" type="text" class="form-control @error('brand') is-invalid @enderror" id="brand" required>
                                    @error('brand')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="purchase_price" class="form-label">Preço de Compra *</label>
                                    <input wire:model="purchase_price" type="number" step="0.01" class="form-control @error('purchase_price') is-invalid @enderror" id="purchase_price" required>
                                    @error('purchase_price')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="selling_price" class="form-label">Preço de Venda *</label>
                                    <input wire:model="selling_price" type="number" step="0.01" class="form-control @error('selling_price') is-invalid @enderror" id="selling_price" required>
                                    @error('selling_price')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="discount" class="form-label">Desconto (%) *</label>
                                    <input wire:model="discount" type="number" min="0" max="100" class="form-control @error('discount') is-invalid @enderror" id="discount" required>
                                    @error('discount')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="stock" class="form-label">Estoque *</label>
                                    <input wire:model="stock" type="number" min="0" class="form-control @error('stock') is-invalid @enderror" id="stock" required>
                                    @error('stock')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" wire:click="closeModal">Cancelar</button>
                            <button type="submit" class="btn btn-primary">
                                {{ $editingProduct ? 'Atualizar' : 'Salvar' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts para controlar o modal -->
    <script>
        document.addEventListener('livewire:init', () => {
            Livewire.on('product-saved', () => {
                // O modal será fechado automaticamente pelo Livewire
            });
        });

        // Controlar abertura/fechamento do modal
        window.addEventListener('show-modal', event => {
            const modal = new bootstrap.Modal(document.getElementById('productModal'));
            modal.show();
        });

        window.addEventListener('hide-modal', event => {
            const modal = bootstrap.Modal.getInstance(document.getElementById('productModal'));
            if (modal) {
                modal.hide();
            }
        });
    </script>
</div>