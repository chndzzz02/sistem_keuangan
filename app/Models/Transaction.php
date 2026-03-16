<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
  use HasFactory;

//banyak transaksi, satu user
  public function user()
  {
    return $this->belongsTo(User::class, 'user_id');

  }
//banyak transaksi, satu akun
  public function account()
  {
    return $this->belongsTo(Account::class, 'account_id');

  }
//banyak transaksi, satu kategori
  public function category()
  {
    return $this->belongsTo(Category::class, 'category_id');

  }

protected $fillable = ['user_id', 'account_id', 'category_id', 'amount', 'description', 'date', 'type', 'status'];
  protected $casts = [
    'date' => 'datetime',
    'type' => 'string',
    'status' => 'string',
];


  protected $attributes = [
    'type' => 'expense', // Default ke pengeluaran
    'status' => 'pending', // Default status transaksi
];

}
