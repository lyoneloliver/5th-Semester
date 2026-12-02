<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderStatusHistoryModel extends Model
{
    protected $table = 'order_status_history';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = [
        'order_id',
        'from_status',
        'to_status',
        'actor_id',
        'note',
        'created_at',
    ];
    protected $useTimestamps = false;
}
