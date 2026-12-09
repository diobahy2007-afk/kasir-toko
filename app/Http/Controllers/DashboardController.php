<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'produk' => Product::count(),
            'kategori' => Category::count(),
            'pelanggan' => Customer::count(),
            'transaksi_hari_ini' => Sale::whereDate('tanggal', today())->count(),
        ];

        return view('dashboard', compact('stats'));
    }
}