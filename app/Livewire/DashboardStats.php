<?php

namespace App\Livewire;

use App\Models\ProductModel;
use App\Models\CategoryModel;
use App\Models\MemberModel;
use App\Models\SupplierModel;
use App\Models\SalesModel;
use App\Models\PurchaseModel;
use Livewire\Component;

class DashboardStats extends Component
{
    public $totalProducts = 0;
    public $totalCategories = 0;
    public $totalMembers = 0;
    public $totalSuppliers = 0;
    public $totalSales = 0;
    public $totalPurchases = 0;
    public $lowStockProducts = 0;
    public $recentProducts = [];

    public function mount()
    {
        $this->loadStats();
    }

    public function loadStats()
    {
        $this->totalProducts = ProductModel::count();
        $this->totalCategories = CategoryModel::count();
        $this->totalMembers = MemberModel::count();
        $this->totalSuppliers = SupplierModel::count();
        $this->totalSales = SalesModel::count();
        $this->totalPurchases = PurchaseModel::count();
        $this->lowStockProducts = ProductModel::where('stock', '<=', 10)->count();
        $this->recentProducts = ProductModel::with('category')
            ->latest()
            ->take(5)
            ->get();
    }

    public function refreshStats()
    {
        $this->loadStats();
        session()->flash('message', 'Estatísticas atualizadas!');
    }

    public function render()
    {
        return view('livewire.dashboard-stats');
    }
}