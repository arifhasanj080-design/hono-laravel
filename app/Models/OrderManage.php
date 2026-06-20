<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderManage extends Model
{
    public function order()
    {
        return $this->belongsTo(Order::class);
    }
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
    public function orderDetail()
    {
        return $this->belongsTo(OrderDetail::class);
    }
}
