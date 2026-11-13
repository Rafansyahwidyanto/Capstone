<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\GasproDataStore;
use Illuminate\Http\Request;

class AdminReportController extends Controller
{
    public function index()
    {
        $orders = GasproDataStore::getOrders();
        $products = GasproDataStore::getProducts();
        $customers = GasproDataStore::getCustomers();

        $totalRevenue = array_reduce($orders, fn($sum, $o) => $sum + ($o['total_amount'] ?? 0), 0);
        $totalOrders = count($orders);
        $totalProducts = count($products);
        $totalCustomers = count($customers);

        return view('admin.reports.index', compact('totalRevenue', 'totalOrders', 'totalProducts', 'totalCustomers', 'orders'));
    }
}
