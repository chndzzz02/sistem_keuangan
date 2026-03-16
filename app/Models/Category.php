<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;
    //satu kategori, banyak transaksi
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    protected $fillable = ['name', 'type'];

    public function getTypeLabelAttribute()
    {
        return $this->type === 'income' ? 'Pemasukan' : ($this->type === 'expense' ? 'Pengeluaran' : '-');
    }
}
