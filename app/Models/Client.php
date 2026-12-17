<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Client extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'last_name',
        'email',
        'password',
        'phone',
        'dni',
        'address',
        'city',
        'postal_code',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'is_active' => 'boolean',
            'email_verified_at' => 'datetime',
        ];
    }

    public function addresses()
    {
        return $this->hasMany(Address::class);
    }

    public function sendPasswordResetNotification($token)
    {
        $this->notify(new \App\Notifications\ClientResetPassword($token));
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function canReview(Product $product): bool
    {
        return $this->orders()
            ->whereIn('status', ['pagado', 'preparando', 'enviado', 'entregado'])
            ->whereHas('products', fn ($products) => $products->whereKey($product->id))
            ->exists();
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

        public function favoriteProducts()
    {
        return $this->belongsToMany(
            Product::class,
            'favorites'
        )->withTimestamps();
    }
    
}
