<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'wallet_id',
        'category_id',
        'amount',
        'type',
        'description',
        'transaction_date',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'transaction_date' => 'date',
        ];
    }

    // Relasi Transaksi ke User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi Transaksi ke Wallet (Dompet)
    public function wallet()
    {
        return $this->belongsTo(Wallet::class);
    }

    // Relasi Transaksi ke Category (Kategori)
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
