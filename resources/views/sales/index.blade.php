{{-- File: resources/views/sales/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Daftar Penjualan')

@section('content')
    <h1>Daftar Penjualan</h1>

    <p><a href="{{ route('sales.create') }}" class="btn">+ Transaksi Baru</a></p>

    <table>
        <thead>
            <tr>
                <th>No. Transaksi</th>
                <th>Tanggal</th>
                <th>Pelanggan</th>
                <th>Kasir</th>
                <th>Total</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($sales as $sale)
                <tr>
                    <td>{{ $sale->nomor_transaksi }}</td>
                    <td>{{ $sale->tanggal->format('d/m/Y H:i') }}</td>
                    <td>{{ $sale->customer?->nama ?? 'Umum' }}</td>
                    <td>{{ $sale->user->name }}</td>
                    <td>Rp {{ number_format($sale->total, 0, ',', '.') }}</td>
                    <td><span class="badge badge-{{ $sale->status }}">{{ ucfirst($sale->status) }}</span></td>
                    <td><a href="{{ route('sales.show', $sale->id) }}">Detail</a></td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">Belum ada transaksi.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $sales->links() }}
@endsection