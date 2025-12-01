<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'invoice_number',
        'user_id',
        'client_name',
        'description',
        'status_id',
        'in_process_at',
        'delivered_at'
    ];

    protected $dates = ['in_process_at','delivered_at','deleted_at'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function status()
    {
        return $this->belongsTo(Status::class);
    }

    public function photos()
    {
        return $this->hasMany(OrderPhoto::class);
    }
}