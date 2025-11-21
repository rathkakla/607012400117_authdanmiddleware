<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Seller extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'sellers';
    
    protected $fillable = [
        'name',
        'email',
        'password',
        'shop_name',
        'description',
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

    /**
     * Relasi dengan products
     */
    public function products()
    {
        return $this->hasMany(Product::class);
    }

    /**
     * Cek apakah user adalah seller
     */
    public function isSeller()
    {
        return true;
    }
}
