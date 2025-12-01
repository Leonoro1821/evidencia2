<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderPhoto extends Model
{
    protected $fillable = ['order_id','type','path','taken_at'];

    protected $dates = ['taken_at'];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}