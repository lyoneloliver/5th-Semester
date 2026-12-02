<?php

namespace App\Models;

use CodeIgniter\Model;

class StoreSettingModel extends Model
{
    protected $table = 'store_settings';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = [
        'shipping_fee',
        'free_shipping_threshold',
        'bank_accounts',
        'payment_instructions',
        'store_contact',
    ];
    protected $useTimestamps = true;
}
