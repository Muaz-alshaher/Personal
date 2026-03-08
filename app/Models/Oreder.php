<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Product;
class Oreder extends Model
{
    protected $fillable = [
        'product_id',
        'quantity',
    ];

   public function user(){
     return $this->belongsTo(User::class) ;
   }

   public function order_items(){
        return $this->belongsToMany(Product::class,'order_items') ;
   }
}
