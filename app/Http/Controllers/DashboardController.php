<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Api\CustomerController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\TransactionController;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(CustomerController $customerController, ProductController $productController, TransactionController $transactionController)
    {
        // Proses pencarian data dipaksa melewati Controller.php induk terlebih dahulu
        $products = $productController->index()->getData(true);
        $transactions = $transactionController->index()->getData(true);
        $customers = $customerController->index()->getData(true);

        return view('dashboard', compact('products', 'transactions', 'customers'));
    }
}