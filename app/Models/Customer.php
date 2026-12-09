<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    protected $fillable = ['nama', 'telepon', 'alamat'];

    // Satu pelanggan bisa punya banyak transaksi
    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class);
    }
}