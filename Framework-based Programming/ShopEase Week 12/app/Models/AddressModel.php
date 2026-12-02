<?php

namespace App\Models;

use CodeIgniter\Model;

class AddressModel extends Model
{
    protected $table = 'addresses';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = [
        'user_id',
        'label',
        'recipient_name',
        'phone',
        'address_line',
        'district',
        'city',
        'province',
        'postal_code',
        'is_primary',
    ];
    protected $useTimestamps = true;
}
