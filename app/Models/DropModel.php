<?php

namespace App\Models;

use CodeIgniter\Model;

class DropModel extends Model
{
    protected $table            = 'drops';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'name', 'slug', 'brand', 'image', 'release_date',
        'retail_price_kes', 'resell_estimate_kes', 'hype_level',
        'raffle_eligible', 'external_link',
    ];

    public function getUpcomingDrops(int $limit = 20): array
    {
        return $this->where('release_date >=', date('Y-m-d H:i:s'))
                    ->orderBy('release_date', 'ASC')
                    ->findAll($limit);
    }

    public function getPastDrops(int $limit = 20): array
    {
        return $this->where('release_date <', date('Y-m-d H:i:s'))
                    ->orderBy('release_date', 'DESC')
                    ->findAll($limit);
    }

    public function getByBrand(string $brand): array
    {
        return $this->like('brand', $brand)
                    ->orderBy('release_date', 'ASC')
                    ->findAll();
    }
}
