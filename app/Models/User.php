<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // --- TAMBAHKAN KODE INI DI BAWAH ---
    /**
     * The "booted" method of the model.
     */
    // protected static function booted(): void
    // {
    //     static::created(function (User $user) {
    //         // Otomatis buat dompet default saat user baru terdaftar
    //         Wallet::create([
    //             'user_id' => $user->id,
    //             'name' => 'Cash (Tunai)',
    //             'balance' => 0,
    //         ]);
    //         Wallet::create([
    //             'user_id' => $user->id,
    //             'name' => 'BCA',
    //             'balance' => 0,
    //         ]);

    //         // Otomatis buat kategori default saat user baru terdaftar
    //         Category::create(['user_id' => $user->id, 'name' => 'Gaji / Pemasukan', 'type' => 'income']);
    //         Category::create(['user_id' => $user->id, 'name' => 'Makanan & Minuman', 'type' => 'expense']);
    //         Category::create(['user_id' => $user->id, 'name' => 'Transportasi', 'type' => 'expense']);
    //         Category::create(['user_id' => $user->id, 'name' => 'Belanja Bulanan', 'type' => 'expense']);
    //     });
    // }
    // ----------------------------------

    public function wallets()
    {
        return $this->hasMany(Wallet::class);
    }

    public function categories()
    {
        return $this->hasMany(Category::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}
