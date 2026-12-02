<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table = 'orders';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = [
        'order_number',
        'user_id',
        'address_label',
        'recipient_name',
        'phone',
        'address_line',
        'district',
        'city',
        'province',
        'postal_code',
        'subtotal',
        'shipping_fee',
        'total',
        'order_status',
        'payment_status',
        'payment_proof',
        'payment_verified_by',
        'payment_verified_at',
        'bank_accounts_snapshot',
        'payment_instructions_snapshot',
        'payment_reviewed_by',
        'payment_reviewed_at',
        'payment_review_note',
        'tracking_number',
        'customer_note',
        'stock_reserved',
    ];
    protected $useTimestamps = true;
}
