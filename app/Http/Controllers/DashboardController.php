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
        $hariIni = Sale::whereDate('tanggal', today())->where('status', 'selesai');

        $stats = [
            'produk' => Product::count(),
            'kategori' => Category::count(),
            'pelanggan' => Customer::count(),
            'transaksi_hari_ini' => (clone $hariIni)->count(),
            'omzet_hari_ini' => (clone $hariIni)->sum('total'),
        ];

        return view('dashboard', compact('stats'));
    }
}