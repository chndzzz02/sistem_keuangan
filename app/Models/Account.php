<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Account extends Model
{
    use HasFactory;

    // banyak akun, satu user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    //satu akun, banyak transaksi
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    protected $fillable = [
        'user_id',
        'name',
        'balance',
    ];
}
