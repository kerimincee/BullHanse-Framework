<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['seller_id', 'name', 'description', 'price', 'image', 'stock'];

    public function getImageUrlAttribute()
    {
        if (!$this->image) {
            return null;
        }
        return 'data:image/jpeg;base64,' . base64_encode($this->image);
    }

    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
