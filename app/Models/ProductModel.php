<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table            = 'products';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'seller_id', 'name', 'slug', 'brand', 'colorway', 'sku',
        'price_kes', 'price_usd', 'condition_rating', 'sizes_available',
        'gender', 'description', 'verified', 'discount_pct', 'images',
        'county_origin', 'status', 'views',
    ];

    protected $useTimestamps = false;

    public function getActiveProducts(int $limit = 40, int $offset = 0, array $filters = []): array
    {
        $builder = $this->where('status', 'active');

        if (!empty($filters['brand'])) {
            $builder->whereIn('brand', (array) $filters['brand']);
        }
        if (!empty($filters['gender'])) {
            $builder->whereIn('gender', (array) $filters['gender']);
        }
        if (!empty($filters['condition'])) {
            $builder->whereIn('condition_rating', (array) $filters['condition']);
        }
        if (!empty($filters['min_price'])) {
            $builder->where('price_kes >=', (float) $filters['min_price']);
        }
        if (!empty($filters['max_price'])) {
            $builder->where('price_kes <=', (float) $filters['max_price']);
        }
        if (!empty($filters['verified'])) {
            $builder->where('verified', 1);
        }
        if (!empty($filters['search'])) {
            $builder->groupStart()
                    ->like('name', $filters['search'])
                    ->orLike('brand', $filters['search'])
                    ->orLike('colorway', $filters['search'])
                    ->orLike('sku', $filters['search'])
                    ->groupEnd();
        }

        $sort = $filters['sort'] ?? 'top_sellers';
        switch ($sort) {
            case 'price_asc':
                $builder->orderBy('price_kes', 'ASC');
                break;
            case 'price_desc':
                $builder->orderBy('price_kes', 'DESC');
                break;
            case 'new_arrivals':
                $builder->orderBy('created_at', 'DESC');
                break;
            default:
                $builder->orderBy('views', 'DESC');
                break;
        }

        return $builder->findAll($limit, $offset);
    }

    public function countActiveProducts(array $filters = []): int
    {
        $builder = $this->where('status', 'active');

        if (!empty($filters['brand'])) {
            $builder->whereIn('brand', (array) $filters['brand']);
        }
        if (!empty($filters['search'])) {
            $builder->groupStart()
                    ->like('name', $filters['search'])
                    ->orLike('brand', $filters['search'])
                    ->groupEnd();
        }

        return $builder->countAllResults();
    }

    public function getBySlug(string $slug): ?array
    {
        return $this->where('slug', $slug)->first();
    }

    public function incrementViews(int $id): void
    {
        $this->set('views', 'views + 1', false)->update($id);
    }

    public function generateSlug(string $name): string
    {
        $slug = url_title($name, '-', true);
        $existing = $this->where('slug', $slug)->countAllResults();
        if ($existing > 0) {
            $slug .= '-' . time();
        }
        return $slug;
    }
}
