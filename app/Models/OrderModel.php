<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table            = 'orders';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'order_ref', 'buyer_id', 'seller_id', 'product_id', 'size_selected',
        'price_kes', 'delivery_fee', 'total_kes', 'delivery_county',
        'delivery_address', 'courier', 'tracking_number', 'status', 'mpesa_receipt',
    ];

    protected $useTimestamps = false;

    public function generateOrderRef(): string
    {
        do {
            $ref = 'KCK-' . strtoupper(substr(md5(uniqid()), 0, 6));
        } while ($this->where('order_ref', $ref)->countAllResults() > 0);

        return $ref;
    }

    public function getOrdersByUser(int $userId, string $role = 'buyer'): array
    {
        $field = $role === 'seller' ? 'seller_id' : 'buyer_id';
        return $this->where($field, $userId)
                    ->orderBy('created_at', 'DESC')
                    ->findAll();
    }

    public function getOrderWithDetails(int $orderId): ?array
    {
        return $this->select('orders.*, products.name as product_name, products.image, users.username as buyer_name')
                    ->join('products', 'products.id = orders.product_id', 'left')
                    ->join('users', 'users.id = orders.buyer_id', 'left')
                    ->where('orders.id', $orderId)
                    ->first();
    }
}
