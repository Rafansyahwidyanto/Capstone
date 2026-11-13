<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\GasproDataStore;
use Illuminate\Http\Request;

class AdminCustomerController extends Controller
{
    public function index()
    {
        $customers = GasproDataStore::getCustomers();
        return view('admin.customers.index', compact('customers'));
    }
}
