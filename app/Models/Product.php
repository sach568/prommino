<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = ['seller_id', 'product_name', 'product_description'];

    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function brands()
    {
        return $this->hasMany(Brand::class);
    }

    public function getTotalPriceAttribute()
    {
        return $this->brands->sum('price');
    }
}