<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\UserModel;

class ProductController extends BaseController
{
    public function detail(string $slug = '')
    {
        $productModel = new ProductModel();
        $userModel    = new UserModel();

        $product = $productModel->getBySlug($slug);

        if (!$product) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Product not found');
        }

        $productModel->incrementViews($product['id']);

        $seller = $userModel->find($product['seller_id'] ?? 0);

        return view('product/detail', [
            'title'   => $product['name'] . ' | KicksCultureKE',
            'product' => $product,
            'seller'  => $seller ?? [
                'username'    => 'KicksCultureKE',
                'seller_tier' => 'elite',
                'avatar'      => 'assets/img/default-avatar.jpg',
            ],
        ]);
    }
}
