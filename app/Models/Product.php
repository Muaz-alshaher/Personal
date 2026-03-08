<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Oreder;

class Product extends Model
{
    protected $fillable = [
        'name',
        'description',
        'price',
    ];
     public function users() {
        return $this->belongsToMany(User::class,'cart');
    }
    public function order() {
        return $this->belongsToMany(Oreder::class,'order_items');
    }

}
