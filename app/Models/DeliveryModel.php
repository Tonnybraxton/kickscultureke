<?php

namespace App\Models;

use CodeIgniter\Model;

class DeliveryModel extends Model
{
    protected $table            = 'counties';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'name', 'delivery_fee_kes', 'estimated_days', 'courier_partner',
    ];

    public function getAllCounties(): array
    {
        return $this->orderBy('name', 'ASC')->findAll();
    }

    public function getDeliveryFee(int $countyId): float
    {
        $county = $this->find($countyId);
        return $county ? (float) $county['delivery_fee_kes'] : 400.00;
    }

    public function getDeliveryInfo(int $countyId): ?array
    {
        return $this->find($countyId);
    }
}
