<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    protected $fillable = ['street', 'city', 'postal_code'];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }
}
