<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = ['category_id', 'kode', 'nama', 'harga', 'stok'];

    // Satu produk termasuk dalam satu kategori
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    // Satu produk bisa muncul di banyak rincian penjualan
    public function saleItems(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }
}