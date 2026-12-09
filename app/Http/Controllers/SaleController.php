<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class SaleController extends Controller
{
    // Daftar semua transaksi
    public function index()
    {
        $sales = Sale::with(['customer', 'user'])
            ->latest('tanggal')
            ->paginate(10);

        return view('sales.index', compact('sales'));
    }

    // Form transaksi baru (hanya produk yang stoknya ada)
    public function create()
    {
        $products = Product::where('stok', '>', 0)->orderBy('nama')->get();
        $customers = Customer::orderBy('nama')->get();

        return view('sales.create', compact('products', 'customers'));
    }

    // Menyimpan transaksi
    public function store(Request $request)
    {
        // 1. Validasi input dari form
        $validated = $request->validate([
            'customer_id' => 'nullable|integer|exists:customers,id',
            'bayar' => 'required|integer|min:0',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|integer|distinct|exists:products,id',
            'items.*.jumlah' => 'required|integer|min:1',
        ], [
            'bayar.required' => 'Uang bayar wajib diisi.',
            'items.required' => 'Pilih minimal satu barang.',
            'items.*.product_id.required' => 'Ada baris barang yang belum memilih produk.',
            'items.*.product_id.distinct' => 'Produk yang sama tidak boleh dipilih dua kali.',
            'items.*.jumlah.min' => 'Jumlah barang minimal 1.',
        ]);

        try {
            // 2. Semua proses di bawah ini satu kesatuan: berhasil semua atau batal semua
            $sale = DB::transaction(function () use ($validated) {
                $total = 0;
                $rows = [];

                foreach ($validated['items'] as $item) {
                    // Kunci baris produk agar tidak diubah transaksi lain saat diproses
                    $product = Product::lockForUpdate()->findOrFail($item['product_id']);

                    if ($product->stok < $item['jumlah']) {
                        throw new RuntimeException(
                            "Stok {$product->nama} tidak cukup (tersisa {$product->stok})."
                        );
                    }

                    // Harga diambil dari database, bukan dari form
                    $subtotal = $product->harga * $item['jumlah'];
                    $total += $subtotal;

                    $rows[] = [
                        'product_id' => $product->id,
                        'jumlah' => $item['jumlah'],
                        'harga' => $product->harga,
                        'subtotal' => $subtotal,
                    ];

                    // Stok berkurang
                    $product->decrement('stok', $item['jumlah']);
                }

                if ($validated['bayar'] < $total) {
                    throw new RuntimeException(
                        'Uang bayar kurang dari total belanja (Rp ' . number_format($total, 0, ',', '.') . ').'
                    );
                }

                // Nomor transaksi: TRX-20261209-0001
                $urut = Sale::whereDate('tanggal', today())->count() + 1;

                // Simpan header
                $sale = Sale::create([
                    'nomor_transaksi' => sprintf('TRX-%s-%04d', now()->format('Ymd'), $urut),
                    'customer_id' => $validated['customer_id'] ?? null,
                    'user_id' => auth()->id(),
                    'tanggal' => now(),
                    'total' => $total,
                    'bayar' => $validated['bayar'],
                    'kembalian' => $validated['bayar'] - $total,
                    'status' => 'selesai',
                ]);

                // Simpan detail
                foreach ($rows as $row) {
                    $sale->items()->create($row);
                }

                return $sale;
            });
        } catch (RuntimeException $e) {
            // Transaksi dibatalkan otomatis (rollback), stok tidak berubah
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('sales.show', $sale->id)
            ->with('success', 'Transaksi berhasil disimpan.');
    }

    // Detail transaksi (struk)
    public function show(string $id)
    {
        $sale = Sale::with(['customer', 'user', 'items.product'])->findOrFail($id);

        return view('sales.show', compact('sale'));
    }

    // Membatalkan transaksi: status jadi batal dan stok dikembalikan
    public function batal(string $id)
    {
        try {
            DB::transaction(function () use ($id) {
                $sale = Sale::lockForUpdate()->with('items')->findOrFail($id);

                if ($sale->status === 'batal') {
                    throw new RuntimeException('Transaksi ini sudah dibatalkan.');
                }

                foreach ($sale->items as $item) {
                    Product::whereKey($item->product_id)->increment('stok', $item->jumlah);
                }

                $sale->update(['status' => 'batal']);
            });
        } catch (RuntimeException $e) {
            return redirect()->route('sales.show', $id)->with('error', $e->getMessage());
        }

        return redirect()->route('sales.show', $id)
            ->with('success', 'Transaksi dibatalkan dan stok dikembalikan.');
    }
}