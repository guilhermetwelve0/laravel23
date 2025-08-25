<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProductModel;
use App\Models\SalesModel;
use App\Models\User;
use App\Models\PurchaseModel;
use App\Models\SupplierModel;
use App\Models\TransactionsModel;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class DashboardController extends Controller
{ 
    public function dashboard(Request $request)
    {
            if(Auth::user()->is_role == 1)
            {
              $tenantId = Auth::id();

              $metrics = Cache::remember('dashboard.metrics.' . $tenantId, 300, function () {
                  $totalProduct = ProductModel::count();
                  $totalSales = SalesModel::TotalSalescount();
                  $totalPurchase = PurchaseModel::count();
                  $totalSupplier = SupplierModel::TotalSupplierCount();
                  $totalWallets = User::sum('wallets');

                  $products = ProductModel::select('name_product', 'selling_price')->get();
                  $chartData = [
                      'categories' => $products->pluck('name_product')->toArray(),
                      'data' => $products->pluck('selling_price')->toArray(),
                  ];

                  return [
                      'TotalProduct' => $totalProduct,
                      'TotalSales' => $totalSales,
                      'TotalPurchase' => $totalPurchase,
                      'TotalSupplier' => $totalSupplier,
                      'TotalWallets' => $totalWallets,
                      'chartData' => $chartData,
                  ];
              });

              $salesData = Cache::remember('dashboard.salesData.' . $tenantId, 300, function () {
                  return SalesModel::selectRaw('member.code_member, SUM(sales.total_item) as total_sales')
                      ->join('member', 'member.id', '=', 'sales.member_id')
                      ->groupBy('member.code_member')
                      ->get();
              });

              $salesWithTransactions = Cache::remember('dashboard.salesWithTransactions.' . $tenantId, 60, function () {
                  return SalesModel::with('transaction')->get();
              });

              $transactions = Cache::remember('dashboard.transactions.' . $tenantId, 60, function () {
                  return TransactionsModel::all();
              });

              return view('dashboard.admin_list', [
                  'chartData' => $metrics['chartData'],
                  'TotalProduct' => $metrics['TotalProduct'],
                  'TotalSales' => $metrics['TotalSales'],
                  'TotalPurchase' => $metrics['TotalPurchase'],
                  'TotalSupplier' => $metrics['TotalSupplier'],
                  'salesData' => $salesData,
                  'TotalWallets' => $metrics['TotalWallets'],
                  'salesWithTransactions' => $salesWithTransactions,
                  'transactions' => $transactions
              ]);  
            }
            else if(Auth::user()->is_role == 2)
            {
                $user_id = Auth::user()->id;
                $data['getWallets'] = User::find($user_id);
                $data['TotalPending'] = TransactionsModel::where('user_id', '=', $user_id)
                ->where('payment_type', '=', 0)->sum('amount');
                $data['TotalCompleted'] = TransactionsModel::where('user_id', '=', $user_id)
                ->where('payment_type', '=', 1)->sum('amount');
                return view('dashboard.user_list', $data);
            }
        }
}