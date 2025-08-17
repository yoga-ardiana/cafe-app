<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    //
    protected $fillable = [
        'user_id','table_number','total','status'
    ];
    public function items(){ 
        return $this->hasMany(OrderItem::class);
    }
}
