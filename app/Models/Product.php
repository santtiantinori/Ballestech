<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'brand_id',
        'model',
        'capacity',
        'color',
        'imei',
        'purchase_price',
        'sale_price',
        'stock',
        'description',
        'is_active',
        'image',
    ];

    public function categories()
    {
        return $this->belongsToMany(Category::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function favoritedByClients()
    {
    return $this->belongsToMany(
        Client::class,
        'favorites'
    )->withTimestamps();
    }

}