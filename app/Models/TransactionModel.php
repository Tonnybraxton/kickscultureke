<?php

namespace App\Models;

use CodeIgniter\Model;

class TransactionModel extends Model
{
    protected $table            = 'transactions';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'order_id', 'mpesa_receipt', 'phone', 'amount', 'type', 'status',
    ];

    protected $useTimestamps = false;

    public function getByMpesaReceipt(string $receipt): ?array
    {
        return $this->where('mpesa_receipt', $receipt)->first();
    }

    public function getOrderTransactions(int $orderId): array
    {
        return $this->where('order_id', $orderId)
                    ->orderBy('created_at', 'DESC')
                    ->findAll();
    }
}
