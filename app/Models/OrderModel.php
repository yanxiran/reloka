<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table         = 'orders';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'order_no', 'user_id', 'email', 'name', 'phone', 'province', 'city', 'address', 'postcode',
        'note', 'shipping', 'shipping_cost', 'payment', 'voucher', 'discount', 'subtotal', 'total',
        'status', 'items', 'tracking_no', 'cancel_reason',
    ];
    protected $useTimestamps = true;
}