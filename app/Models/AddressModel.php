<?php

namespace App\Models;

use CodeIgniter\Model;

class AddressModel extends Model
{
    protected $table         = 'addresses';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['user_id', 'label', 'name', 'phone', 'province', 'city', 'address', 'postcode', 'is_primary'];
    protected $useTimestamps = true;

    public function forUser(int $uid): array
    {
        return $this->where('user_id', $uid)->orderBy('is_primary', 'DESC')->orderBy('id', 'ASC')->findAll();
    }

    public function primaryFor(int $uid): ?array
    {
        return $this->where('user_id', $uid)->orderBy('is_primary', 'DESC')->orderBy('id', 'ASC')->first();
    }
}