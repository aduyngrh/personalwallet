<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Wallet extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'balance',
    ];

    // Relasi: 1 Wallet dimiliki oleh 1 User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi: 1 Wallet memiliki banyak Transactions
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}
