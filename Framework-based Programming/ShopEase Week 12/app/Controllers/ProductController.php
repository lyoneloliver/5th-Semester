<?php

namespace App\Controllers;

use App\Models\ProductModel;

class ProductController extends BaseController
{
    public function index()
    {
        $model = new ProductModel();
        $keyword = $this->request->getGet('q');

        if ($keyword) {
            $model->like('name', $keyword);
        }

        $products = $model
            ->select('products.*')
            ->join('categories', 'categories.id = products.category_id', 'left')
            ->groupStart()
                ->where('categories.is_active', 1)
                ->orWhere('products.category_id', null)
            ->groupEnd()
            ->where('products.status', 'active')
            ->orderBy('products.name', 'ASC')
            ->paginate(12);

        return view('frontend/products', [
            'products' => $products,
            'pager' => $model->pager,
            'keyword' => $keyword,
        ]);
    }

    public function show($slug)
    {
        $product = (new ProductModel())
            ->select('products.*')
            ->join('categories', 'categories.id = products.category_id', 'left')
            ->groupStart()
                ->where('categories.is_active', 1)
                ->orWhere('products.category_id', null)
            ->groupEnd()
            ->where('products.slug', $slug)
            ->where('products.status', 'active')
            ->first();

        if (!$product) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Produk tidak ditemukan');
        }

        $user = service('autentikasi')->user();

        return view('frontend/product_detail', [
            'product' => $product,
            'isCustomer' => $user !== null && $user['role'] === 'customer',
        ]);
    }
}
