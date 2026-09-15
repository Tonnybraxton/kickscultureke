<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\DropModel;

class HomeController extends BaseController
{
    public function index()
    {
        $featured = [];

        try {
            $productModel = new ProductModel();
            $featured = $productModel->where('status', 'active')
                                      ->orderBy('views', 'DESC')
                                      ->findAll(8);
        } catch (\Exception $e) {
            log_message('debug', 'DB not available, using sample data: ' . $e->getMessage());
        }

        return view('home/index', [
            'title'    => 'KicksCultureKE | Kenya\'s #1 Sneaker Marketplace',
            'featured' => $featured,
        ]);
    }

    public function shop()
    {
        $products   = [];
        $totalPages = 1;
        $request    = $this->request;
        $page       = (int) ($request->getGet('page') ?? 1);

        try {
            $productModel = new ProductModel();
            $perPage = 40;
            $offset  = ($page - 1) * $perPage;

            $filters = [
                'brand'     => $request->getGet('brand'),
                'gender'    => $request->getGet('gender'),
                'condition' => $request->getGet('condition'),
                'min_price' => $request->getGet('min_price'),
                'max_price' => $request->getGet('max_price'),
                'verified'  => $request->getGet('verified'),
                'search'    => $request->getGet('q'),
                'sort'      => $request->getGet('sort'),
            ];

            $products   = $productModel->getActiveProducts($perPage, $offset, $filters);
            $totalCount = $productModel->countActiveProducts($filters);
            $totalPages = max(1, (int) ceil($totalCount / $perPage));
        } catch (\Exception $e) {
            log_message('debug', 'DB not available: ' . $e->getMessage());
        }

        return view('shop/index', [
            'title'       => 'Shop Sneakers | KicksCultureKE',
            'products'    => $products,
            'totalPages'  => $totalPages,
            'currentPage' => $page,
        ]);
    }

    public function search()
    {
        return $this->shop();
    }

    public function category(string $slug = '')
    {
        $products   = [];
        $totalPages = 1;
        $request    = $this->request;
        $page       = (int) ($request->getGet('page') ?? 1);

        $brandMap = [
            'air-jordan' => 'Air Jordan', 'nike' => 'Nike', 'adidas' => 'Adidas',
            'new-balance' => 'New Balance', 'asics' => 'ASICS', 'converse' => 'Converse',
            'vans' => 'Vans', 'puma' => 'Puma', 'reebok' => 'Reebok',
            'safari-kenya' => 'Safari Kenya', 'bata' => 'Bata',
            'yeezy' => 'Adidas', 'nike-sb' => 'Nike', 'nike-basketball' => 'Nike',
            'nike-running' => 'Nike', 'air-max' => 'Nike', 'nike-foamposite' => 'Nike',
            'adidas-samba' => 'Adidas', 'ultraboost' => 'Adidas',
        ];

        $brand = $brandMap[$slug] ?? ucwords(str_replace('-', ' ', $slug));

        try {
            $productModel = new ProductModel();
            $perPage = 40;
            $offset  = ($page - 1) * $perPage;
            $filters = ['brand' => $brand, 'sort' => $request->getGet('sort') ?? 'top_sellers'];
            $products   = $productModel->getActiveProducts($perPage, $offset, $filters);
            $totalCount = $productModel->countActiveProducts($filters);
            $totalPages = max(1, (int) ceil($totalCount / $perPage));
        } catch (\Exception $e) {
            log_message('debug', 'DB not available: ' . $e->getMessage());
        }

        return view('shop/index', [
            'title'       => $brand . ' Sneakers | KicksCultureKE',
            'products'    => $products,
            'totalPages'  => $totalPages,
            'currentPage' => $page,
        ]);
    }
}
