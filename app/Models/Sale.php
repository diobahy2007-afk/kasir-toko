<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sale extends Model
{
    protected $fillable = [
        'nomor_transaksi', 'customer_id', 'user_id',
        'tanggal', 'total', 'bayar', 'kembalian', 'status',
    ];

    // Kolom tanggal otomatis menjadi objek tanggal (bisa diformat)
    protected function casts(): array
    {
        return [
            'tanggal' => 'datetime',
        ];
    }

    // Pelanggan (boleh kosong untuk pembeli umum)
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    // Kasir yang melayani
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Rincian barang yang dibeli
    public function items(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }
}