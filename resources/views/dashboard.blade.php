{{-- File: resources/views/dashboard.blade.php --}}
@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <h1>Dashboard</h1>
    <p>Halo, {{ auth()->user()->name }}. Berikut ringkasan toko hari ini.</p>

    <div class="stats">
        <div class="stat-card">
            <div class="angka">{{ $stats['produk'] }}</div>
            <div class="label">Jenis Produk</div>
        </div>
        <div class="stat-card">
            <div class="angka">{{ $stats['kategori'] }}</div>
            <div class="label">Kategori</div>
        </div>
        <div class="stat-card">
            <div class="angka">{{ $stats['pelanggan'] }}</div>
            <div class="label">Pelanggan Terdaftar</div>
        </div>
        <div class="stat-card">
            <div class="angka">{{ $stats['transaksi_hari_ini'] }}</div>
            <div class="label">Transaksi Hari Ini</div>
        </div>
                <div class="stat-card">
            <div class="angka">Rp {{ number_format($stats['omzet_hari_ini'], 0, ',', '.') }}</div>
            <div class="label">Omzet Hari Ini</div>
        </div>
    </div>
@endsection