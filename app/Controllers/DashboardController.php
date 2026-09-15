<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\ProductModel;
use App\Models\OrderModel;

class DashboardController extends BaseController
{
    protected function requireAuth()
    {
        if (!session()->get('user_id')) {
            return redirect()->to('auth/login');
        }
        return null;
    }

    public function index()
    {
        $redirect = $this->requireAuth();
        if ($redirect) return $redirect;

        $userModel    = new UserModel();
        $productModel = new ProductModel();
        $orderModel   = new OrderModel();

        $userId = session()->get('user_id');
        $user   = $userModel->find($userId);

        $orders = $orderModel->select('orders.*, products.name as product_name, users.username as buyer_name')
                             ->join('products', 'products.id = orders.product_id', 'left')
                             ->join('users', 'users.id = orders.buyer_id', 'left')
                             ->where('orders.seller_id', $userId)
                             ->orderBy('orders.created_at', 'DESC')
                             ->findAll(10);

        $totalSales     = $orderModel->where('seller_id', $userId)->where('status', 'delivered')->countAllResults();
        $activeListings = $productModel->where('seller_id', $userId)->where('status', 'active')->countAllResults();

        $revenue = $orderModel->selectSum('total_kes')
                              ->where('seller_id', $userId)
                              ->where('status', 'delivered')
                              ->first();

        $pendingPayout = $orderModel->selectSum('total_kes')
                                    ->where('seller_id', $userId)
                                    ->where('status', 'paid')
                                    ->first();

        return view('dashboard/seller', [
            'title'  => 'Dashboard | KicksCultureKE',
            'user'   => $user ?? ['username' => 'User', 'seller_tier' => 'fresh', 'kickscore' => 0],
            'orders' => $orders,
            'stats'  => [
                'total_sales'     => $totalSales,
                'active_listings' => $activeListings,
                'revenue'         => $revenue['total_kes'] ?? 0,
                'revenue_change'  => 12,
                'sales_change'    => 8,
                'pending_payout'  => $pendingPayout['total_kes'] ?? 0,
            ],
        ]);
    }

    public function listings()
    {
        $redirect = $this->requireAuth();
        if ($redirect) return $redirect;

        return view('dashboard/seller', [
            'title'  => 'My Listings | KicksCultureKE',
            'user'   => ['username' => session()->get('username'), 'seller_tier' => session()->get('seller_tier') ?? 'fresh', 'kickscore' => 0],
            'orders' => [],
            'stats'  => ['total_sales' => 0, 'active_listings' => 0, 'revenue' => 0, 'revenue_change' => 0, 'sales_change' => 0, 'pending_payout' => 0],
        ]);
    }
}
