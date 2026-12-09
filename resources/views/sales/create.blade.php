{{-- File: resources/views/sales/create.blade.php --}}
@extends('layouts.app')

@section('title', 'Transaksi Baru')

@section('content')
    <h1>Transaksi Penjualan Baru</h1>
    <p><a href="{{ route('sales.index') }}">&larr; Kembali ke daftar penjualan</a></p>

    @if ($errors->any())
        <div class="alert-error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('sales.store') }}" method="POST">
        @csrf

        <label for="customer_id">Pelanggan</label>
        <select name="customer_id" id="customer_id">
            <option value="">Pelanggan umum</option>
            @foreach ($customers as $customer)
                <option value="{{ $customer->id }}" @selected(old('customer_id') == $customer->id)>
                    {{ $customer->nama }}
                </option>
            @endforeach
        </select>

        <h3>Barang yang Dibeli</h3>
        <table>
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                    <th></th>
                </tr>
            </thead>
            <tbody id="body-item"></tbody>
        </table>
        <p><button type="button" id="btn-tambah" class="btn btn-secondary">+ Tambah Barang</button></p>

        <p><strong>Total: <span id="total">Rp 0</span></strong></p>

        <label for="bayar">Uang Bayar (Rp)</label>
        <input type="number" name="bayar" id="bayar" min="0" value="{{ old('bayar') }}">
        <p>Kembalian: <strong id="kembalian">Rp 0</strong></p>

        <button type="submit" class="btn">Simpan Transaksi</button>
    </form>

    <script>
        // Data produk dari server (untuk pilihan dan perhitungan di layar)
        const products = @json($products->map(fn ($p) => [
            'id' => $p->id,
            'nama' => $p->nama,
            'harga' => $p->harga,
            'stok' => $p->stok,
        ]));
        // Isian sebelumnya (kalau server menolak, form terisi kembali)
        const oldItems = @json(old('items', []));

        const body = document.getElementById('body-item');
        const rupiah = n => 'Rp ' + Number(n).toLocaleString('id-ID');
        let idx = 0;

        function cariProduk(id) {
            return products.find(p => p.id == id);
        }

        function tambahBaris(productId = '', jumlah = 1) {
            const tr = document.createElement('tr');

            const tdProduk = document.createElement('td');
            const sel = document.createElement('select');
            sel.name = `items[${idx}][product_id]`;
            sel.add(new Option('-- Pilih produk --', ''));
            products.forEach(p => {
                sel.add(new Option(`${p.nama} (stok ${p.stok})`, p.id, false, p.id == productId));
            });
            tdProduk.appendChild(sel);

            const tdHarga = document.createElement('td');
            tdHarga.className = 'harga';

            const tdJumlah = document.createElement('td');
            const inp = document.createElement('input');
            inp.type = 'number';
            inp.min = 1;
            inp.value = jumlah;
            inp.name = `items[${idx}][jumlah]`;
            tdJumlah.appendChild(inp);

            const tdSub = document.createElement('td');
            tdSub.className = 'subtotal';

            const tdAksi = document.createElement('td');
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'btn btn-danger';
            btn.textContent = 'Hapus';
            btn.addEventListener('click', () => { tr.remove(); hitung(); });
            tdAksi.appendChild(btn);

            [tdProduk, tdHarga, tdJumlah, tdSub, tdAksi].forEach(td => tr.appendChild(td));
            sel.addEventListener('change', hitung);
            inp.addEventListener('input', hitung);

            body.appendChild(tr);
            idx++;
            hitung();
        }

        function hitung() {
            let total = 0;
            body.querySelectorAll('tr').forEach(tr => {
                const p = cariProduk(tr.querySelector('select').value);
                const jumlah = parseInt(tr.querySelector('input').value) || 0;
                const sub = p ? p.harga * jumlah : 0;
                tr.querySelector('.harga').textContent = p ? rupiah(p.harga) : '-';
                tr.querySelector('.subtotal').textContent = p ? rupiah(sub) : '-';
                total += sub;
            });

            document.getElementById('total').textContent = rupiah(total);

            const bayar = parseInt(document.getElementById('bayar').value) || 0;
            const kembali = bayar - total;
            document.getElementById('kembalian').textContent =
                kembali >= 0 ? rupiah(kembali) : 'Uang bayar kurang ' + rupiah(-kembali);
        }

        document.getElementById('btn-tambah').addEventListener('click', () => tambahBaris());
        document.getElementById('bayar').addEventListener('input', hitung);

        const daftarLama = Object.values(oldItems);
        if (daftarLama.length > 0) {
            daftarLama.forEach(it => tambahBaris(it.product_id, it.jumlah));
        } else {
            tambahBaris();
        }
    </script>
@endsection