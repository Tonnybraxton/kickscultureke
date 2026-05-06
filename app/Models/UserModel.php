<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'username', 'email', 'phone', 'password_hash', 'role',
        'county_id', 'kickscore', 'seller_tier', 'mpesa_number',
        'avatar', 'bio',
    ];

    protected $useTimestamps = false;

    protected $validationRules = [
        'username'      => 'required|min_length[3]|max_length[50]|is_unique[users.username]',
        'email'         => 'required|valid_email|is_unique[users.email]',
        'phone'         => 'required|min_length[10]|max_length[15]',
        'password_hash' => 'required|min_length[8]',
    ];

    protected $validationMessages = [
        'username' => [
            'is_unique' => 'This username is already taken.',
        ],
        'email' => [
            'is_unique' => 'An account with this email already exists.',
        ],
    ];

    public function findByLogin(string $login): ?array
    {
        return $this->where('email', $login)
                    ->orWhere('username', $login)
                    ->first();
    }

    public function updateKickScore(int $userId): void
    {
        $db = \Config\Database::connect();
        $totalSales = $db->table('orders')
            ->where('seller_id', $userId)
            ->where('status', 'delivered')
            ->countAllResults();

        $tier = 'fresh';
        if ($totalSales > 200) {
            $tier = 'legend';
        } elseif ($totalSales > 50) {
            $tier = 'elite';
        } elseif ($totalSales > 10) {
            $tier = 'certified';
        }

        $this->update($userId, [
            'kickscore'   => $totalSales,
            'seller_tier' => $tier,
        ]);
    }
}
