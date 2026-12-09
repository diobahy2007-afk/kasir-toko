{{-- File: resources/views/sales/show.blade.php --}}
@extends('layouts.app')

@section('title', 'Detail Transaksi')

@section('content')
    <h1>Detail Transaksi</h1>
    <p><a href="{{ route('sales.index') }}">&larr; Kembali ke daftar penjualan</a></p>

    <table>
        <tr><th>No. Transaksi</th><td>{{ $sale->nomor_transaksi }}</td></tr>
        <tr><th>Tanggal</th><td>{{ $sale->tanggal->format('d/m/Y H:i') }}</td></tr>
        <tr><th>Pelanggan</th><td>{{ $sale->customer?->nama ?? 'Umum' }}</td></tr>
        <tr><th>Kasir</th><td>{{ $sale->user->name }}</td></tr>
        <tr><th>Status</th><td><span class="badge badge-{{ $sale->status }}">{{ ucfirst($sale->status) }}</span></td></tr>
    </table>

    <h2>Rincian Barang</h2>
    <table>
        <thead>
            <tr>
                <th>Produk</th>
                <th>Harga</th>
                <th>Jumlah</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($sale->items as $item)
                <tr>
                    <td>{{ $item->product->nama }}</td>
                    <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                    <td>{{ $item->jumlah }}</td>
                    <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr><th colspan="3">Total</th><td>Rp {{ number_format($sale->total, 0, ',', '.') }}</td></tr>
            <tr><th colspan="3">Bayar</th><td>Rp {{ number_format($sale->bayar, 0, ',', '.') }}</td></tr>
            <tr><th colspan="3">Kembalian</th><td>Rp {{ number_format($sale->kembalian, 0, ',', '.') }}</td></tr>
        </tfoot>
    </table>

    @if ($sale->status === 'selesai')
        <form action="{{ route('sales.batal', $sale->id) }}" method="POST"
              onsubmit="return confirm('Batalkan transaksi ini? Stok barang akan dikembalikan.')">
            @csrf
            @method('PATCH')
            <button type="submit" class="btn btn-danger">Batalkan Transaksi</button>
        </form>
    @endif
@endsection